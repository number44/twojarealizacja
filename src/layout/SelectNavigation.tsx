// src/blocks/components/SelectNabigation.tsx

import React, { type CSSProperties, useEffect, useState } from "react";
import { getHeaders } from "../helpers/http";

// Define the Props interface with a generic key K
interface PropsI<T, K extends keyof T> {
  attributes: T;
  setAttributes: (attributes: T) => void;
  AttributesKey: K; // The key to access the advert place ID
}

// The new generic constraint ensures that 'T' has a property at key 'K' that is a number.
// T must be an object, and the property at key K must be a RecordI.

interface RecordI {
  [key: string]: string | number;
}

const SelectNabigation = <T extends Record<K, RecordI>, K extends keyof T>({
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

  const fetchNavigations = async () => {
    setIsLoading(true);
    let url = "";
    try {
      const response = await fetch(url, {
        method: "GET",
        headers: getHeaders(),
      });
      if (!response.ok) {
        throw new Error("Network response was not ok");
      }
      const data = await response.json();
      console.log("data", data);
    } catch (error) {
      console.error("Error fetching data:", error);
      throw error;
    } finally {
      setIsLoading(false);
    }
  };
  useEffect(() => {
    console.log("wpApiSettings", wpApiSettings);
  }, []);
  if (isLoading) {
    return <div>Loading...</div>;
  }
  return <div className="grid-1 gap-1" style={styles}></div>;
};

export default SelectNabigation;

const styles: CSSProperties = {};
