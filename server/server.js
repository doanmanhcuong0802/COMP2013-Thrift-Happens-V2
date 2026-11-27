const express = require("express");
const mongoose = require("mongoose");
const cors = require("cors");
require("dotenv").config();

const app = express();

// Middleware
app.use(cors());
app.use(express.json());

// MongoDB Connection
mongoose
  .connect(process.env.MONGO_URI)
  .then(() => {
    console.log("MongoDB Connected Successfully!");
  })
  .catch((error) => {
    console.log("MongoDB Connection Error:", error);
  });

// Product Schema
const productSchema = new mongoose.Schema(
  {},
  {
    strict: false,
  }
);

const Product = mongoose.model("Product", productSchema);

// Test API
app.get("/", (req, res) => {
  res.send("Thrift Happens API is running!");
});

// GET all products
app.get("/api/products", async (req, res) => {
  try {
    const products = await Product.find().sort({ id: 1 });

    res.status(200).json(products);
  } catch (error) {
    res.status(500).json({
      message: "Failed to get products",
      error: error.message,
    });
  }
});

// POST - Upload products
app.post("/api/products", async (req, res) => {
  try {
    const products = req.body;

    if (!Array.isArray(products) || products.length === 0) {
      return res.status(400).json({
        message: "Products must be a non-empty array",
      });
    }

    const operations = products.map((product) => ({
      replaceOne: {
        filter: { id: product.id },
        replacement: product,
        upsert: true,
      },
    }));

    const result = await Product.bulkWrite(operations);

    res.status(200).json({
      message: "Products uploaded successfully!",
      total: products.length,
      inserted: result.upsertedCount,
      updated: result.modifiedCount,
    });
  } catch (error) {
    res.status(500).json({
      message: "Upload failed",
      error: error.message,
    });
  }
});

// DELETE product by ID
app.delete("/api/products/:id", async (req, res) => {
  try {
    const id = Number(req.params.id);

    const result = await Product.deleteOne({ id });

    if (result.deletedCount === 0) {
      return res.status(404).json({
        message: "Product not found",
      });
    }

    res.status(200).json({
      message: "Product deleted successfully!",
    });
  } catch (error) {
    res.status(500).json({
      message: "Delete failed",
      error: error.message,
    });
  }
});

// UPDATE product by ID
app.put("/api/products/:id", async (req, res) => {
  try {
    const id = Number(req.params.id);

    const updatedProduct = await Product.findOneAndUpdate(
      { id },
      { $set: req.body },
      {
        new: true,
        runValidators: true,
      }
    );

    if (!updatedProduct) {
      return res.status(404).json({
        message: "Product not found",
      });
    }

    res.status(200).json({
      message: "Product updated successfully!",
      product: updatedProduct,
    });
  } catch (error) {
    res.status(500).json({
      message: "Update failed",
      error: error.message,
    });
  }
});

// Start Server
const PORT = process.env.PORT || 5000;

app.listen(PORT, () => {
  console.log(`Server running on port ${PORT}`);
});
