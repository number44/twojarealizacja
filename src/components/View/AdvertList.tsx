// src/blocks/components/AdvertList.tsx

import React, { CSSProperties, useEffect, useMemo, useState } from "react";
import { getHeaders } from "../../helpers/http";
import MediaElement from "../Elements/MediaElement";
import PostThumbnailElement from "../Elements/PostThumbnailElement";
import { preventDefault } from "../../helpers/prevent";

// Define the Props interface with a generic key K
interface PropsI<T, K extends keyof T> {
  attributes: T;
  setAttributes: (attributes: T) => void;
  AttributesKey: K; // The key to access the advert place ID
  size?: SizeT;
}

type SizeT = "small" | "medium" | "large";

interface AdvertI {
  id?: number;
  place_id: number;
  title: string;
  newTab: boolean;
  url: string;
  advert_type: "picture" | "custom" | "html";
  customHtml?: string;
  media_id: number;
  color: string;
  tag: string;
  text: string;
  order_by: number;
}

// The new generic constraint ensures that 'T' has a property at key 'K' that is a number.
// T must be an object, and the property at key K must be a number.
const AdvertList = <T extends Record<K, number>, K extends keyof T>({
  attributes,
  setAttributes,
  AttributesKey,
  size = "medium",
}: PropsI<T, K>) => {
  const [isLoading, setIsLoading] = useState(true);
  const [adverts, setAdverts] = useState<AdvertI[]>([]);
  const mediaIdKey = Object.keys(attributes).find((key) => key.endsWith("media_id"));
  const hasMediaId = mediaIdKey && attributes[mediaIdKey as keyof typeof attributes];

  const fetchAdverts = async () => {
    try {
      const url = wpApiSettings.api_url + "academy_advert?place_id=" + attributes[AttributesKey];
      const response = await fetch(url, {
        method: "GET",
        headers: getHeaders(),
      });
      if (!response.ok) {
        throw new Error("Network response was not ok");
      }
      const respJson = await response.json();
      const data: AdvertI[] = respJson.data.records;

      setAdverts(data);
    } catch (error) {
    } finally {
      setIsLoading(false);
    }
  };
  useEffect(() => {
    fetchAdverts();
  }, [attributes[AttributesKey]]);

  if (isLoading) {
    return <div>Loading...</div>;
  }
  return <>{adverts?.map((item: AdvertI) => <Advert key={item.id} advert={item} size={size} />)}</>;
};

export default AdvertList;

const styles: CSSProperties = {};

interface AdvertPropsI {
  advert: AdvertI;
  size: SizeT;
}
const Advert = ({ advert, size }: AdvertPropsI) => {
  const classes = useMemo(() => {
    switch (size) {
      case "small":
        return "advert advert-sm";
      case "medium":
        return "advert advert-md";
      case "large":
        return "advert advert-lg";
      default:
        return "advert advert-md";
    }
  }, [size]);

  if (advert.advert_type === "picture") {
    return (
      <a title={advert.text} href={advert.url} onClick={preventDefault} className={classes}>
        <div className="advert-figure">
          <PostThumbnailElement media_id={advert.media_id} className="image-cover" />
        </div>
      </a>
    );
  }
  if (advert.advert_type === "html") {
    return (
      <a title={advert.text} href={advert.url} onClick={preventDefault} className={classes}>
        <div dangerouslySetInnerHTML={{ __html: advert.customHtml ? advert.customHtml : "" }} />
      </a>
    );
  }
  return (
    <a title={advert.text} href={advert.url} onClick={preventDefault} className={classes}>
      <div className="text-md advert-tag  px-1 uppercase fw-500">{advert.tag}</div>
      <div className="advert-figure">
        <MediaElement media_id={advert.media_id} className="image-cover" />
      </div>
      <div className="advert-content">{advert.text}</div>
    </a>
  );
};
