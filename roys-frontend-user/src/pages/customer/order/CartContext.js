import React, { createContext, useContext, useState } from "react";

const CartContext = createContext();

export const useCart = () => {
  return useContext(CartContext);
};

export const CartProvider = ({ children }) => {
  const [cartItems, setCartItems] = useState(JSON.parse(localStorage.getItem("cartData")) || []);

  const updateCart = (items) => {
    setCartItems(items);
    localStorage.setItem("cartData", JSON.stringify(items));
  };

  const addToCart = (item) => {
    const updatedCart = [...cartItems, item];
    updateCart(updatedCart);
  };

  return (
    <CartContext.Provider value={{ cartItems, updateCart, addToCart }}>
      {children}
    </CartContext.Provider>
  );
};
