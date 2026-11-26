import { useState } from "react";
import type { ClothingProduct } from "../data/data";
import ItemsContainer from "./ItemsContainer";
import NavBar from "./NavBar";
import CheckoutContainer from "./CheckoutContainer";

interface ThriftHappensAppProps {
  products: ClothingProduct[];
}

export interface ItemsContainerProps {
  products: ClothingProduct[];
  itemsQuantity: ItemsQuantity[];
  handleAdjustQuantityCounter: (
    id: number,
    delta: number,
    quantity: number,
  ) => void;
  handleAddToCheckout: (
    id: number,
    image: string,
    name: string,
    quantity: number,
    userQuantity: number,
    price: number,
  ) => void;
}

export interface ItemsQuantity {
  id: number;
  userQuantity: number;
  remainQuantity: number;
}

export interface CheckoutItem {
  id: number;
  name: string;
  price: number;
  userQuantity: number;
  quantity: number;
  image: string;
}

export interface CheckoutContainerProps {
  checkoutItems: CheckoutItem[];
  checkoutTotal: number;
  handleRemoveFromCheckout: (id: number) => void;
  handleEmptyCheckout: () => void;
}

export default function ThriftHappensApp({
  products,
}: ThriftHappensAppProps) {
  const [itemsQuantity, setItemsQuantity] = useState<ItemsQuantity[]>(
    products.map((prod) => ({
      id: prod.id,
      userQuantity: 0,
      remainQuantity: prod.quantity,
    })),
  );

  const [checkoutItems, setCheckoutItems] = useState<CheckoutItem[]>([]);

  function handleAdjustQuantityCounter(
    id: number,
    delta: number,
    quantity: number,
  ) {
    setItemsQuantity((prevData) =>
      prevData.map((prev) => {
        if (prev.id !== id) return prev;

        if (delta > 0 && (prev.remainQuantity <= 0 || quantity <= 0)) {
          return prev;
        }

        if (delta < 0 && prev.userQuantity <= 0) {
          return prev;
        }

        return {
          ...prev,
          userQuantity: prev.userQuantity + delta,
          remainQuantity: prev.remainQuantity - delta,
        };
      }),
    );
  }

  function handleAddToCheckout(
    id: number,
    image: string,
    name: string,
    quantity: number,
    userQuantity: number,
    price: number,
  ) {
    if (userQuantity <= 0) return;

    setCheckoutItems((prevCheckout) => {
      const exists = prevCheckout.some((item) => item.id === id);

      if (exists) {
        return prevCheckout.map((item) =>
          item.id === id
            ? {
                ...item,
                userQuantity: item.userQuantity + userQuantity,
                quantity: quantity + userQuantity,
              }
            : item,
        );
      }

      return [
        ...prevCheckout,
        {
          id,
          image,
          name,
          quantity: quantity + userQuantity,
          userQuantity,
          price,
        },
      ];
    });

    setItemsQuantity((prevItems) =>
      prevItems.map((prev) =>
        prev.id === id
          ? { ...prev, userQuantity: 0 }
          : prev,
      ),
    );
  }

  function handleRemoveFromCheckout(id: number) {
    setCheckoutItems((prevItems) =>
      prevItems.filter((item) => item.id !== id),
    );

    const originalProduct = products.find((prod) => prod.id === id);

    if (!originalProduct) return;

    setItemsQuantity((prevItems) =>
      prevItems.map((item) =>
        item.id === id
          ? {
              ...item,
              userQuantity: 0,
              remainQuantity: originalProduct.quantity,
            }
          : item,
      ),
    );
  }

  function handleEmptyCheckout() {
    setItemsQuantity(
      products.map((prod) => ({
        id: prod.id,
        userQuantity: 0,
        remainQuantity: prod.quantity,
      })),
    );

    setCheckoutItems([]);
  }

  const checkoutTotal = checkoutItems.reduce(
    (total, item) => total + item.price * item.userQuantity,
    0,
  );

  return (
    <div>
      <NavBar />

      <div className="MainAppBody">
        <ItemsContainer
          products={products}
          itemsQuantity={itemsQuantity}
          handleAdjustQuantityCounter={handleAdjustQuantityCounter}
          handleAddToCheckout={handleAddToCheckout}
        />

        <CheckoutContainer
          checkoutItems={checkoutItems}
          checkoutTotal={checkoutTotal}
          handleRemoveFromCheckout={handleRemoveFromCheckout}
          handleEmptyCheckout={handleEmptyCheckout}
        />
      </div>
    </div>
  );
}
