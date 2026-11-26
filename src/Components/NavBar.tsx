import logo from "../assets/images/logo.png";

export default function NavBar() {
  return (
    <div className="NavBar">
      <img
        src={logo}
        alt="Thrift Happens Logo"
        width="150px"
      />
    </div>
  );
}
