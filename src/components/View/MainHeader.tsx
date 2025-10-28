// src/blocks/components/MainHeaderView.tsx

import React, { CSSProperties, MouseEvent, useEffect, useState } from "react";
import { getHeaders } from "../../helpers/http";
import { preventDefault } from "../../helpers/prevent";

// Define the Props interface with a generic key K
interface PropsI<T, K extends keyof T> {
  attributes: T;
  setAttributes: (attributes: T) => void;
  advertPlaceKey: K; // The key to access the advert place ID
  classes?: string;
}
interface TitleI {
  text: string;
  level: number;
  align: string;
  url: string;
  newTab: boolean;
}
// The new generic constraint ensures that 'T' has a property at key 'K' that is a number.
// T must be an object, and the property at key K must be a number.
const MainHeaderView = <T extends Record<K, TitleI>, K extends keyof T>({
  attributes,
  setAttributes,
  advertPlaceKey,
  classes = "",
}: PropsI<T, K>) => {
  const { text = "Text Heading", level = 2, align = "center", url = "#", newTab = false } = attributes[advertPlaceKey];

  const linkAttributes = newTab ? { target: "_blank", rel: "noopener noreferrer" } : {};

  // Determine the heading component based on the 'level' prop
  const HeadingTag = `h${level}` as keyof JSX.IntrinsicElements;

  // Determine the alignment class
  const alignmentClass = `heading-${align}`;
  return (
    <div className="wrapper">
      <a
        href={url}
        title={text}
        onClick={preventDefault}
        className={`heading my-3 py-3 ${alignmentClass} ${classes}`}
        {...linkAttributes} // Spread the link attributes
      >
        <HeadingTag>{text}</HeadingTag>
      </a>
    </div>
  );
};

export default MainHeaderView;

const styles: CSSProperties = {};
