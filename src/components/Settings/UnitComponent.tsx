// src/blocks/components/Settings/UnitComponent.tsx

import React, { CSSProperties, useEffect, useMemo, useState } from "react";
import { getHeaders } from "../../helpers/http";
import { BaseControl, RangeControl, SelectControl, useBaseControlProps } from "@wordpress/components";

// Define the Props interface with a generic key K
interface PropsI<T, K extends keyof T> {
  attributes: T;
  setAttributes: (attributes: T) => void;
  AttributesKey: K; // The key to access the advert place ID
  unit: UnitT;
  min?: number;
  max?: number;
  step?: number;
}

type UnitT = "px" | "%" | "em" | "rem";
// The new generic constraint ensures that 'T' has a property at key 'K' that is a number.
// T must be an object, and the property at key K must be a number.
const UnitComponent = <T extends Record<K, string>, K extends keyof T>({
  attributes,
  setAttributes,
  AttributesKey,
  unit = "%",
  min = 0,
  max = 100,
  step = 1,
}: PropsI<T, K>) => {
  const [value, setValue] = useState<number>(() => {
    return attributes[AttributesKey].replace(unit, "") ? +attributes[AttributesKey].replace(unit, "") : 2;
  });

  const [isLoading, setIsLoading] = useState(false);
  const mediaIdKey = Object.keys(attributes).find((key) => key.endsWith("media_id"));
  const hasMediaId = mediaIdKey && attributes[mediaIdKey as keyof typeof attributes];

  if (isLoading) {
    return <div>Loading...</div>;
  }
  return (
    <BaseControl>
      <BaseControl.VisualLabel>
        {AttributesKey.toString().replace("_", " ").toUpperCase()} - ({unit})
      </BaseControl.VisualLabel>
      <div className=" w-full flex items-center" style={styles}>
        <RangeControl
          value={value}
          onChange={(value) => {
            if (!value) return;
            setValue(value);
            setAttributes({
              ...attributes,
              [AttributesKey]: `${value}${unit}`,
            });
          }}
          min={min}
          max={max}
          step={step}
          style={{ width: "100%" }}
        />
      </div>
    </BaseControl>
  );
};

export default UnitComponent;

const styles: CSSProperties = {
  display: "grid",
  gridTemplateColumns: "1fr auto",
};
