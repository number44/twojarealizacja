import { __ } from "@wordpress/i18n";
import { PanelColorSettings } from "@wordpress/block-editor";
import { type AttributesI, type ColorAttributeKeys } from "./types"; // Assuming 'types' is in the same directory as edit.tsx

// --- Type Definitions for Color Settings ---

// 1. Define a type for a single color object, consistent with block.json
interface ColorSettingI {
  label: string;
  slug: string;
  color: string;
}

// 2. Define the keys that hold the color arrays based on block.json

// 3. Define a type that maps only the color keys to their expected array type.
type ColorAttributes = {
  [K in ColorAttributeKeys]: ColorSettingI[];
};

// 4. Helper type for type assertion (assuming AttributesI includes ColorAttributes)
type AttributesWithColors = AttributesI & ColorAttributes;

// --- Component Props Interface ---

// Use a type parameter K that is constrained to the known color attribute keys.
interface GeneratePanelColorSettingsPropsI<K extends ColorAttributeKeys> {
  attributes: AttributesI;
  setAttributes: (attrs: Partial<AttributesI>) => void;
  attributeKey: K; // The specific key, e.g., "progress_colors"
}

// --- GeneratePanelColorSettings Component ---

export const GeneratePanelColorSettings = <K extends ColorAttributeKeys>({
  attributes,
  setAttributes,
  attributeKey,
}: GeneratePanelColorSettingsPropsI<K>) => {
  // FIX: Cast attributes to AttributesWithColors to satisfy the compiler
  // that attributeKey (type K) is a valid index for attributes.
  const colorAttributes = attributes as AttributesWithColors;
  const colorArray = colorAttributes[attributeKey];

  if (!colorArray || !Array.isArray(colorArray)) {
    return null;
  }

  // Generate the title from the attribute key (e.g., "progress_colors" -> "Progress Colors")
  const title = attributeKey
    .replace("_colors", "")
    .replace("_", " ")
    .toUpperCase();

  return (
    <PanelColorSettings
      title={__(title)}
      colorSettings={colorArray.map((colorItem, index) => ({
        value: colorItem.color,
        onChange: (newColor) => {
          // Create a copy of the current color array for the specific attribute
          const newColorArray = [...colorArray];

          // Update the color property of the specific item in the array
          newColorArray[index] = {
            ...colorItem,
            color: newColor || "",
          };

          // Update the block attributes for the specific key
          setAttributes({
            [attributeKey]: newColorArray,
          } as Partial<AttributesI>);
        },
        label: __(colorItem.label),
      }))}
    />
  );
};
