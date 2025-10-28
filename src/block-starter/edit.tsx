import { __ } from "@wordpress/i18n";

import {
  InspectorControls,
  useBlockProps,
  PanelColorSettings,
} from "@wordpress/block-editor";
import {
  Panel,
  PanelBody,
  TextControl,
  RangeControl,
  RadioControl,
  ToggleControl,
} from "@wordpress/components";
import { type AttributesI } from "./types";

interface PropsI {
  attributes: AttributesI;
  setAttributes: (attributes: Partial<AttributesI>) => void;
}

export default function Edit({ attributes, setAttributes }: PropsI) {
  const blockProps = useBlockProps();

  return (
    <>
      <InspectorControls group="settings">
        <Panel>
          <PanelBody title="Hash Identifier" initialOpen={false}>
            <TextControl
              label={__("Hash Identifier", "my-custom-block")}
              value={attributes.identifier}
              prefix="#"
              onChange={(text: string) => {
                setAttributes({
                  ...attributes,
                  identifier: text,
                });
              }}
              __next40pxDefaultSize
              __nextHasNoMarginBottom
            />
          </PanelBody>
        </Panel>
      </InspectorControls>
      <InspectorControls group="styles">
        <Panel>
          <PanelColorSettings
            title={__("Colors")}
            colorSettings={[
              {
                value: attributes.colors.accent,
                onChange: (accentColor) =>
                  setAttributes({
                    ...attributes,
                    colors: {
                      ...attributes.colors,
                      accent: accentColor ? accentColor : "#bb0b00",
                    },
                  }),
                label: __("Accent"),
              },
              {
                value: attributes.colors.background,
                onChange: (backgroundColor) =>
                  setAttributes({
                    ...attributes,
                    colors: {
                      ...attributes.colors,
                      background: backgroundColor ? backgroundColor : "#bb0b00",
                    },
                  }),
                label: __("Background"),
              },
            ]}
          />
        </Panel>
      </InspectorControls>

      <section {...blockProps}>
        {"block-starter".toUpperCase().replace(/-/g, "_")}
      </section>
    </>
  );
}
