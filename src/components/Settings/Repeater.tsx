// src/blocks/components/Repeater.tsx
import React, { type CSSProperties, useMemo, useState } from "react";
import { Button } from "@wordpress/components";
import { Icon, arrowUp, arrowDown, trash } from "@wordpress/icons";
import { __ } from "@wordpress/i18n";

// Generic types for the Repeater component
// Note: These are the same types you already have, no change needed here.
interface RepeaterProps<T, K extends keyof T, I> {
  attributes: T;
  setAttributes: (attributes: T) => void;
  attributesKey: K;
  initialItem: I;
  renderItem: (props: ItemProps<T, K, I>) => JSX.Element;
  styles?: CSSProperties;
}

// Generic types for the renderItem prop
// Note: These are also the same.
export interface ItemProps<T, K extends keyof T, I> {
  item: I;
  index: number;
  length: number;
  attributes: T;
  setAttributes: (attributes: T) => void;
  attributesKey: K;
  updateItem: (updatedItem: I) => void;
  deleteItem: (item: I) => void;
  moveUp: (item: I) => void;
  moveDown: (item: I) => void;
}

const Repeater = <
  T extends Record<K, I[]>,
  K extends keyof T,
  I extends { order: number },
>({
  attributes,
  setAttributes,
  attributesKey,
  initialItem,
  renderItem,
  styles,
}: RepeaterProps<T, K, I>) => {
  // All other functions (`useMemo`, `addItem`, `moveUp`, `moveDown`, `deleteItem`, `updateItem`) remain the same.
  // ... (existing code for the component's logic)

  // Sort items by their 'order' property
  const sortedItems = useMemo(() => {
    if (!attributes[attributesKey]) {
      return [];
    }
    return [...attributes[attributesKey]].sort((a, b) => a.order - b.order);
  }, [attributes[attributesKey]]);

  const addItem = () => {
    const newItem = {
      ...initialItem,
      order: attributes[attributesKey].length + 1,
    };
    setAttributes({
      ...attributes,
      [attributesKey]: [...attributes[attributesKey], newItem],
    });
  };

  const moveUp = (item: I) => {
    if (item.order <= 1) return;
    const newItems = attributes[attributesKey].map((itm) => {
      if (itm.order === item.order) return { ...itm, order: item.order - 1 };
      if (itm.order === item.order - 1) return { ...itm, order: item.order };
      return itm;
    });
    setAttributes({
      ...attributes,
      [attributesKey]: [...newItems],
    });
  };

  const moveDown = (item: I) => {
    if (item.order >= sortedItems.length) return;
    const newItems = attributes[attributesKey].map((itm) => {
      if (itm.order === item.order) return { ...itm, order: item.order + 1 };
      if (itm.order === item.order + 1) return { ...itm, order: item.order };
      return itm;
    });
    setAttributes({
      ...attributes,
      [attributesKey]: [...newItems],
    });
  };

  const deleteItem = (item: I) => {
    const newItems = attributes[attributesKey]
      .filter((itm) => itm.order !== item.order)
      .sort((a, b) => a.order - b.order)
      .map((itm, index) => ({
        ...itm,
        order: index + 1,
      }));

    setAttributes({
      ...attributes,
      [attributesKey]: [...newItems],
    });
  };

  const updateItem = (updatedItem: Partial<I>) => {
    const newItems = attributes[attributesKey].map((itm) => {
      if (itm.order === updatedItem.order) {
        return updatedItem;
      }
      return itm;
    });
    setAttributes({
      ...attributes,
      [attributesKey]: newItems,
    });
  };

  const handleDelete = (item: I) => {
    if (!window.confirm("Are you sure you want to delete this item?")) {
      return;
    }
    deleteItem(item);
  };

  if (!Array.isArray(attributes[attributesKey])) {
    return <div>Loading...</div>;
  }

  return (
    <div className="grid-1 gap-1" style={styles}>
      {sortedItems.map((item, index) => (
        <div className="grid px-1 py-1 gap-2 paper">
          <div className="flex justify-between items-center">
            <div>
              <Button
                onClick={() => moveUp(item)}
                disabled={item.order === 1}
                icon={
                  <svg
                    xmlns="http://www.w3.org/2000/svg"
                    fill="none"
                    viewBox="0 0 24 24"
                    strokeWidth={1.5}
                    stroke="currentColor"
                    className="size-6"
                  >
                    <path
                      strokeLinecap="round"
                      strokeLinejoin="round"
                      d="M4.5 10.5 12 3m0 0 7.5 7.5M12 3v18"
                    />
                  </svg>
                }
              />
              <Button
                onClick={() => moveDown(item)}
                disabled={item.order === length}
                icon={
                  <svg
                    xmlns="http://www.w3.org/2000/svg"
                    fill="none"
                    viewBox="0 0 24 24"
                    strokeWidth={1.5}
                    stroke="currentColor"
                    className="size-6"
                  >
                    <path
                      strokeLinecap="round"
                      strokeLinejoin="round"
                      d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3"
                    />
                  </svg>
                }
              />
            </div>
            <Button
              icon={
                <svg
                  xmlns="http://www.w3.org/2000/svg"
                  fill="none"
                  viewBox="0 0 24 24"
                  strokeWidth={1.5}
                  className="size-6"
                >
                  <path
                    strokeLinecap="round"
                    strokeLinejoin="round"
                    fill="#fff"
                    stroke="#4c4f56"
                    d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"
                  />
                </svg>
              }
              onClick={() => handleDelete(item)}
            />
          </div>
          {renderItem({
            item,
            index,
            length: sortedItems.length,
            attributes,
            setAttributes,
            attributesKey,
            updateItem,
            deleteItem,
            moveUp,
            moveDown,
          })}
        </div>
      ))}
      <Button
        title={__("Add Item", "my-custom-block")}
        variant="primary"
        onClick={addItem}
        icon={"plus"}
      ></Button>
    </div>
  );
};

export default Repeater;
