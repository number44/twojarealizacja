// src/blocks/components/PostQuery.tsx

import React, { CSSProperties, use, useEffect, useMemo, useState } from "react";
import { getHeaders } from "../../helpers/http";
import { useSelect } from "@wordpress/data";
import { FormTokenField, QueryControls, RangeControl, SelectControl } from "@wordpress/components";
import { __ } from "@wordpress/i18n";

// Define the Props interface with a generic key K
interface PropsI<T, K extends keyof T> {
  attributes: T;
  setAttributes: (attributes: T) => void;
  attributeKey: K; // The key to access the advert place ID
}
interface QueryI {
  orderBy: "title" | "date" | "id" | "rand";
  order: "asc" | "desc";
  selectedCategories: number[];
  numberOfItems: number;
}
const PostQuery = <T extends Record<K, QueryI>, K extends keyof T>({ attributes, setAttributes, attributeKey }: PropsI<T, K>) => {
  const { categoriesList, authorList, isResolvingCategories, isResolvingAuthors, postsList } = useSelect((select: any) => {
    const { getEntityRecords, isResolving } = select("core");
    return {
      postsList: getEntityRecords("postType", "post", { per_page: -1 }) || [],
      isResolvingPosts: isResolving("getEntityRecords", ["postType", "post", { per_page: -1 }]),
      categoriesList: getEntityRecords("taxonomy", "category", { per_page: -1 }) || [],
      authorList: getEntityRecords("root", "user", { per_page: -1 }) || [],
      isResolvingCategories: isResolving("getEntityRecords", ["taxonomy", "category", { per_page: -1 }]),
      isResolvingAuthors: isResolving("getEntityRecords", ["root", "user", { per_page: -1 }]),
    };
  }, []);

  const isLoading = isResolvingCategories || isResolvingAuthors;

  const selectedCategies = useMemo(() => {
    const newArr: string[] = categoriesList
      .filter((item: CategoryI) => attributes[attributeKey].selectedCategories.includes(item.id))
      .map((item: CategoryI) => {
        return item.name;
      });
    return newArr;
  }, [categoriesList, attributes[attributeKey].selectedCategories]);
  useEffect(() => {
    const newArr: string[] = categoriesList
      .filter((item: CategoryI) => selectedCategies.includes(item.name))
      .map((item: CategoryI) => {
        return item.name;
      });
  }, [attributes[attributeKey].selectedCategories, categoriesList]);
  const changeCategories = (value: string[]) => {
    const newArr: number[] = categoriesList
      .filter((item: CategoryI) => value.includes(item.name))
      .map((item: CategoryI) => {
        return item.id;
      });

    updateQuery({ selectedCategories: newArr });
  };

  // This is the key function to update the nested object.
  const updateQuery = (newQuery: Partial<QueryI>) => {
    setAttributes({ ...attributes, [attributeKey]: { ...attributes[attributeKey], ...newQuery } });
  };
  if (isLoading) {
    return <div>Loading...</div>;
  }
  // Render a loading state while data is being fetched
  if (isLoading || !categoriesList || categoriesList.length === 0) {
    return <div>Loading...</div>;
  }
  return (
    <div className="grid gap-2" style={styles}>
      <div className="w-full overflow-hidden">
        <FormTokenField
          label={__("Categories", "my-custom-block")}
          onChange={(value) => {
            const newSuggsetions: string[] = value as string[];
            changeCategories(newSuggsetions);
          }}
          value={selectedCategies}
          suggestions={categoriesList.map((item: CategoryI) => item.name)}
          __next40pxDefaultSize
          __nextHasNoMarginBottom
        />
      </div>
      <div className="">
        <RangeControl
          __nextHasNoMarginBottom
          __next40pxDefaultSize
          label={__("Posts per page", "my-custom-block")}
          help={__("Number of posts per page.", "my-custom-block")}
          value={attributes[attributeKey].numberOfItems}
          onChange={(value) => {
            updateQuery({ numberOfItems: value });
          }}
          min={2}
          max={12}
        />
      </div>
      <div className=" flex-grow">
        <SelectControl
          label={__("Order by", "my-custom-block")}
          value={attributes[attributeKey].orderBy}
          options={[
            { label: "Title", value: "title" },
            { label: "Date", value: "date" },
            { label: "ID", value: "id" },
            { label: "Random", value: "rand" },
          ]}
          onChange={(value) => {
            updateQuery({ orderBy: value });
          }}
          __nextHasNoMarginBottom
          __next40pxDefaultSize
        />
      </div>
      {attributes[attributeKey].orderBy !== "rand" && (
        <div className=" flex-grow">
          <SelectControl
            label={__("Order", "my-custom-block")}
            value={attributes[attributeKey].order}
            options={[
              { label: "Ascending", value: "asc" },
              { label: "Descending", value: "desc" },
            ]}
            onChange={(value) => {
              updateQuery({ order: value });
            }}
            __nextHasNoMarginBottom
            __next40pxDefaultSize
          />
        </div>
      )}
    </div>
  );
};

export default PostQuery;
const styles: CSSProperties = {};
interface CategoryI {
  id: number;
  name: string;
  parent: number;
}
