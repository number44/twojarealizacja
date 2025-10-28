import { type CSSProperties, useState } from "react";

interface PropsI<T, K extends keyof T> {
  attributes: T;
  setAttributes: (attributes: Partial<T>) => void;
  attributesKey: K;
}

const BaseComponent = <T extends Record<K, QueryI>, K extends keyof T>({
  attributes,
  setAttributes,
  attributesKey,
}: PropsI<T, K>) => {
  const [isLoading, setIsLoading] = useState(true);

  if (isLoading) {
    return <div>Loading...</div>;
  }
  return <div className="grid-1 gap-1" style={styles}></div>;
};

export default BaseComponent;

const styles: CSSProperties = {};
interface QueryI {
  per_page: number;
  order: "asc" | "desc";
  order_by: "date" | "title" | "id" | "rand";
  categories: number[];
}
