// src/blocks/components/MainHeader.tsx

import React, { CSSProperties, useEffect, useState } from "react";
import { getHeaders } from "../../helpers/http";
import { RadioControl, RangeControl, TextControl, ToggleControl } from "@wordpress/components";
import { __ } from "@wordpress/i18n";

// Define the Props interface with a generic key K
interface PropsI<T, K extends keyof T> {
  attributes: T;
  setAttributes: (attributes: T) => void;
  advertPlaceKey: K; // The key to access the advert place ID
}
export interface TitleI {
  text: string;
  level: number;
  align: string;
  url: string;
  newTab: boolean;
}

// The new generic constraint ensures that 'T' has a property at key 'K' that is a number.
// T must be an object, and the property at key K must be a number.
const MainHeader = <T extends Record<K, TitleI>, K extends keyof T>({ attributes, setAttributes, advertPlaceKey }: PropsI<T, K>) => {
  const mediaIdKey = Object.keys(attributes).find((key) => key.endsWith("media_id"));
  const hasMediaId = mediaIdKey && attributes[mediaIdKey as keyof typeof attributes];
  return (
    <div className="grid-1 gap-1" style={styles}>
      <TextControl
        label={__("Title Text", "my-custom-block")}
        value={attributes[advertPlaceKey].text}
        onChange={(text: string) => {
          setAttributes({
            ...attributes,
            [advertPlaceKey]: { ...attributes[advertPlaceKey], text },
          });
        }}
        __next40pxDefaultSize
        __nextHasNoMarginBottom
      />
      {/* 
      set   attributes[advertPlaceKey].url link
      */}
      <TextControl
        label={__("Title URL", "my-custom-block")}
        value={attributes[advertPlaceKey].url}
        onChange={(url: string) => {
          setAttributes({
            ...attributes,
            [advertPlaceKey]: { ...attributes[advertPlaceKey], url },
          });
        }}
        __next40pxDefaultSize
        __nextHasNoMarginBottom
      />
      <RangeControl
        label={__("Heading Level", "my-custom-block")}
        value={attributes[advertPlaceKey].level}
        onChange={(level: number | undefined) => {
          setAttributes({
            ...attributes,
            title: { ...attributes[advertPlaceKey], level: level || 1 },
          });
        }}
        min={1}
        max={6}
        __next40pxDefaultSize
        __nextHasNoMarginBottom
      />
      <RadioControl
        label={__("Text Alignment", "my-custom-block")}
        selected={attributes[advertPlaceKey].align}
        options={[
          { label: "Left", value: "left" },
          { label: "Center", value: "center" },
        ]}
        onChange={(value: string) => {
          setAttributes({
            ...attributes,
            title: { ...attributes[advertPlaceKey], align: value },
          });
        }}
      />
      <ToggleControl
        label={__("Open Link in New Tab", "my-custom-block")}
        help={__("Enable to open the title link in a new browser tab.", "my-custom-block")}
        checked={attributes[advertPlaceKey].newTab}
        onChange={(isChecked: boolean) => {
          setAttributes({
            ...attributes,
            title: {
              ...attributes[advertPlaceKey],
              newTab: isChecked,
            },
          });
        }}
        __nextHasNoMarginBottom
      />
    </div>
  );
};

export default MainHeader;

const styles: CSSProperties = {};
