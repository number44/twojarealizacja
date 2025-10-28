// src/blocks/components/GenerateLinks.tsx

import React, { type CSSProperties, useEffect, useState } from "react";
import { getHeaders } from "../helpers/http";

// Define the Props interface with a generic key K
interface PropsI<T, K extends keyof T> {
  attributes: T;
  setAttributes: (attributes: T) => void;
  AttributesKey: K; // The key to access the advert place ID
}

// The new generic constraint ensures that 'T' has a property at key 'K' that is a number.
// T must be an object, and the property at key K must be a number.
const GenerateLinks = <T extends Record<K, number>, K extends keyof T>({
  attributes,
  setAttributes,
  AttributesKey,
}: PropsI<T, K>) => {
  const [isLoading, setIsLoading] = useState(true);
  const mediaIdKey = Object.keys(attributes).find((key) =>
    key.endsWith("media_id")
  );
  const hasMediaId =
    mediaIdKey && attributes[mediaIdKey as keyof typeof attributes];
  if (isLoading) {
    return <div>Loading...</div>;
  }
  return <div className="grid-1 gap-1" style={styles}></div>;
};

export default GenerateLinks;

const styles: CSSProperties = {};
