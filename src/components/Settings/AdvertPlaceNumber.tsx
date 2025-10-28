// src/blocks/components/BaseComponent.tsx

import React, { CSSProperties, useEffect, useState } from "react";
import { getHeaders } from "../../helpers/http";
import { MenuGroup, MenuItemsChoice } from "@wordpress/components";

// Define the Props interface with a generic key K
interface PropsI<T, K extends keyof T> {
  attributes: T;
  setAttributes: (attributes: T) => void;
  advertPlaceKey: K; // The key to access the advert place ID
}

interface AdvertPlaceI {
  id: number;
  title: string;
}

interface ChoiceI {
  info: string;
  label: string;
  value: string;
}

// The new generic constraint ensures that 'T' has a property at key 'K' that is a number.
// T must be an object, and the property at key K must be a number.
const AdvertPlaceNumber = <T extends Record<K, number>, K extends keyof T>({ attributes, setAttributes, advertPlaceKey }: PropsI<T, K>) => {
  const [isLoading, setIsLoading] = useState(true);
  const [advertPlaces, setAdvertPlaces] = useState<AdvertPlaceI[]>([]);
  const [choices, setChoices] = useState<ChoiceI[]>([]);

  const getAdvertPlaces = async () => {
    try {
      const url = wpApiSettings.api_url + "academy_advert_place";
      const response = await fetch(url, {
        method: "GET",
        headers: getHeaders(),
      });
      if (!response.ok) {
        throw new Error("Network response was not ok");
      }
      const respJson = await response.json();
      const data: AdvertPlaceI[] = respJson.data.map((item: AdvertPlaceI) => ({
        id: +item.id,
        title: item.title,
      }));
      setAdvertPlaces(data);

      const choicesArr: ChoiceI[] = data.map((item) => ({
        info: `${item.title} Id - ${item.id}`,
        label: item.title,
        value: item.id.toString(),
      }));
      setChoices(choicesArr);
    } catch (error) {
      console.error("Error fetching advert places:", error);
      // It's a good practice to handle errors gracefully
      // For instance, setting choices to an empty array
      setAdvertPlaces([]);
      setChoices([]);
    } finally {
      setIsLoading(false);
    }
  };

  useEffect(() => {
    getAdvertPlaces();
  }, []);

  if (isLoading) {
    return <div>Loading...</div>;
  }

  return (
    <div className="grid-1 gap-1">
      <MenuGroup label="">
        <MenuItemsChoice
          onHover={(value) => {}}
          choices={choices}
          onSelect={(value) => {
            // Fix: Create a new attributes object to trigger a re-render for both components
            const newAttributes = { ...attributes };
            newAttributes[advertPlaceKey] = +value as T[K]; // Type assertion is needed here
            setAttributes(newAttributes);
          }}
          value={attributes[advertPlaceKey]?.toString() || ""}
        />
      </MenuGroup>
    </div>
  );
};
export default AdvertPlaceNumber;
