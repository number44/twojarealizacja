// src/blocks/components/Heading.tsx

import React, { CSSProperties, useEffect, useState } from "react";
import { getHeaders } from "../../helpers/http";
import { RangeControl, TextControl, ToggleControl } from "@wordpress/components";
import { __ } from "@wordpress/i18n";

// Define the Props interface with a generic key K
interface PropsI<T, K extends keyof T> {
  attributes: T;
  setAttributes: (attributes: T) => void;
  AttributesKey: K; // The key to access the advert place ID
}
export interface HeadingI {
  text: string;
  level: number;
  url: string;
  newTab: boolean;
}

// The new generic constraint ensures that 'T' has a property at key 'K' that is a number.
// T must be an object, and the property at key K must be a number.
const Heading = <T extends Record<K, HeadingI>, K extends keyof T>({ attributes, setAttributes, AttributesKey }: PropsI<T, K>) => {
  const [isLoading, setIsLoading] = useState(false);
  const mediaIdKey = Object.keys(attributes).find((key) => key.endsWith("media_id"));
  const hasMediaId = mediaIdKey && attributes[mediaIdKey as keyof typeof attributes];
  if (isLoading) {
    return <div>Loading...</div>;
  }
  return (
    <div className="grid-1 gap-1" style={styles}>
      <TextControl
        label={__("Title Text", "my-custom-block")}
        value={attributes[AttributesKey].text}
        onChange={(text: string) => {
          setAttributes({
            ...attributes,
            [AttributesKey]: { ...attributes[AttributesKey], text },
          });
        }}
        __next40pxDefaultSize
        __nextHasNoMarginBottom
      />
      <TextControl
        label={__("Title URL", "my-custom-block")}
        value={attributes[AttributesKey].url}
        onChange={(url: string) => {
          setAttributes({
            ...attributes,
            [AttributesKey]: { ...attributes[AttributesKey], url },
          });
        }}
        __next40pxDefaultSize
        __nextHasNoMarginBottom
      />
      <RangeControl
        label={__("Heading Level", "my-custom-block")}
        value={attributes[AttributesKey].level}
        onChange={(level: number | undefined) => {
          setAttributes({
            ...attributes,
            [AttributesKey]: { ...attributes[AttributesKey], level: level || 1 },
          });
        }}
        min={1}
        max={6}
        __next40pxDefaultSize
        __nextHasNoMarginBottom
      />
      <ToggleControl
        label={__("Open Link in New Tab", "my-custom-block")}
        help={__("Enable to open the title link in a new browser tab.", "my-custom-block")}
        checked={attributes[AttributesKey].newTab}
        onChange={(isChecked: boolean) => {
          setAttributes({
            ...attributes,
            [AttributesKey]: {
              ...attributes[AttributesKey],
              newTab: isChecked,
            },
          });
        }}
        __nextHasNoMarginBottom
      />
    </div>
  );
};

export default Heading;

const styles: CSSProperties = {};
