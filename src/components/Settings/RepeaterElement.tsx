// src/blocks/components/RepeaterElement.tsx
import React from "react";
import { ItemProps } from "./Repeater"; // Import the existing type

// The RepeaterElement component will take the renderItem function as a prop
// along with the other props required for rendering a single item.
interface RepeaterElementProps<T, K extends keyof T, I> {
  // The renderItem prop is a function that takes ItemProps and returns a JSX element.
  renderItem: (props: ItemProps<T, K, I>) => JSX.Element;
  itemProps: ItemProps<T, K, I>;
}

const RepeaterElement = <T extends Record<K, I[]>, K extends keyof T, I extends { order: number }>({
  renderItem,
  itemProps,
}: RepeaterElementProps<T, K, I>) => {
  // Call the renderItem function with the provided itemProps
  return renderItem(itemProps);
};

export default RepeaterElement;
