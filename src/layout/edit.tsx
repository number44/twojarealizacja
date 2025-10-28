import { __ } from "@wordpress/i18n";
import {
  useBlockProps,
  InnerBlocks,
  InspectorControls,
  PanelColorSettings,
} from "@wordpress/block-editor";
import { type AttributesI, type LinkI, type ColorAttributeKeys } from "./types";
import {
  Panel,
  PanelBody,
  TextControl,
  ToggleControl,
} from "@wordpress/components";
import { useEffect, useMemo } from "react";

import Repeater, { type ItemProps } from "../components/Settings/Repeater";

interface ColorSettingI {
  label: string;
  slug: string;
  color: string;
}

import { GeneratePanelColorSettings } from "./GeneratePanelColorSettings";

type ColorAttributes = {
  [K in ColorAttributeKeys]: ColorSettingI[];
};

type AttributesWithColors = AttributesI & ColorAttributes;

interface PropsI {
  attributes: AttributesI;
  clientId: string;
  setAttributes: (attrs: Partial<AttributesI>) => void;
}
const MY_TEMPLATE: [string, Record<string, any>][] = [["core/image", {}]];
interface ColorAttribute {
  label: string;
  slug: string; // Used to create the CSS variable name
  color: string; // The color value
}
export default function Edit({ attributes, setAttributes, clientId }: PropsI) {
  // const { insertBlock } = useDispatch(blockEditorStore); // Unused
  const { progress_colors = [], navbar_colors = [] } = attributes;

  const allColors: ColorAttribute[] = [
    ...(progress_colors || []),
    ...(navbar_colors || []),
  ];

  const customProperties = allColors.reduce(
    (styles: Record<string, string>, colorObj: ColorAttribute) => {
      if (colorObj && colorObj.slug && colorObj.color) {
        const cssVariableName = `--${colorObj.slug}-color`;

        // TypeScript is now happy because 'styles' is a Record<string, string>
        styles[cssVariableName] = `${colorObj.color} !important`;
      }
      return styles;
    },

    {} as Record<string, string>
  );

  useEffect(() => {
    console.log("customProperties", customProperties);
  }, []);
  const blockProps = useBlockProps({
    style: customProperties,
  });
  const colorKeys = useMemo(() => {
    return (
      Object.keys(attributes) as Array<keyof AttributesWithColors>
    ).filter((key) => key.endsWith("_colors")) as ColorAttributeKeys[]; // Assert the result is the defined color keys
  }, [attributes]);
  const initialLink: LinkI = {
    text: "Link",
    url: "#",
    newTab: false,
    order: attributes.desktop_navbar_links.length + 1,
  };

  return (
    <>
      <InspectorControls group="settings">
        <Panel>
          <PanelBody title="Phone" initialOpen={false}>
            <TextControl
              label="Prefix"
              help="Prefix for phone number. F.e. +48 or +44"
              value={attributes.phone.prefix}
              onChange={(prefix) => {
                setAttributes({
                  phone: {
                    ...attributes.phone,
                    prefix,
                  },
                });
              }}
              style={{ width: "5rem" }}
              maxLength={3}
              __next40pxDefaultSize
              __nextHasNoMarginBottom
            />

            <TextControl
              className=""
              label="Phone"
              help="Phone number"
              value={attributes.phone.tel}
              onChange={(tel) => {
                setAttributes({
                  phone: {
                    ...attributes.phone,
                    tel,
                  },
                });
              }}
              __next40pxDefaultSize
              __nextHasNoMarginBottom
            />
          </PanelBody>
          <PanelBody title="Social Media" initialOpen={false}>
            <TextControl
              label="Facebook"
              help="Facebook User Id"
              value={attributes.socials.facebook}
              onChange={(value) => {
                setAttributes({
                  socials: {
                    ...attributes.socials,
                    facebook: value,
                  },
                });
              }}
              __next40pxDefaultSize
              __nextHasNoMarginBottom
            />
            <TextControl
              label="Instagram"
              help="Instagram User Id"
              value={attributes.socials.instagram}
              onChange={(value) => {
                setAttributes({
                  socials: {
                    ...attributes.socials,
                    instagram: value,
                  },
                });
              }}
              __next40pxDefaultSize
              __nextHasNoMarginBottom
            />
          </PanelBody>
          <PanelBody title="Deskop Navigation" initialOpen={false}>
            <Repeater
              attributes={attributes}
              setAttributes={setAttributes}
              attributesKey={"desktop_navbar_links"}
              initialItem={initialLink}
              renderItem={(
                props: ItemProps<AttributesI, "desktop_navbar_links", LinkI>
              ) => (
                <>
                  <TextControl
                    value={props.item.text}
                    label="Link Text"
                    help="Link`s Text visible on site"
                    onChange={(value) => {
                      props.updateItem({ ...props.item, text: value });
                    }}
                    __next40pxDefaultSize
                    __nextHasNoMarginBottom
                  />
                  <TextControl
                    value={props.item.url}
                    label={__("Link URL", "my-custom-block")}
                    help={__(
                      "f.e `/about` or  `https://google.com`",
                      "my-custom-block"
                    )}
                    onChange={(value) => {
                      props.updateItem({ ...props.item, url: value });
                    }}
                    __next40pxDefaultSize
                    __nextHasNoMarginBottom
                  />
                  <ToggleControl
                    label={__("Open Link in New Tab", "my-custom-block")}
                    help={__(
                      "Enable to open the title link in a new browser tab.",
                      "my-custom-block"
                    )}
                    checked={props.item.newTab}
                    onChange={(isChecked: boolean) => {
                      props.updateItem({ ...props.item, newTab: isChecked });
                    }}
                    __nextHasNoMarginBottom
                  />
                </>
              )}
            />
          </PanelBody>
          <PanelBody title="Mobile Navigation" initialOpen={false}>
            <Repeater
              attributes={attributes}
              setAttributes={setAttributes}
              attributesKey={"mobile_navbar_links"}
              initialItem={initialLink}
              renderItem={(
                props: ItemProps<AttributesI, "mobile_navbar_links", LinkI>
              ) => (
                <>
                  <TextControl
                    value={props.item.text}
                    label="Link Text"
                    help="Link`s Text visible on site"
                    onChange={(value) => {
                      props.updateItem({ ...props.item, text: value });
                    }}
                    __next40pxDefaultSize
                    __nextHasNoMarginBottom
                  />
                  <TextControl
                    value={props.item.url}
                    label={__("Link URL", "my-custom-block")}
                    help={__(
                      "f.e `/about` or  `https://google.com`",
                      "my-custom-block"
                    )}
                    onChange={(value) => {
                      props.updateItem({ ...props.item, url: value });
                    }}
                    __next40pxDefaultSize
                    __nextHasNoMarginBottom
                  />
                  <ToggleControl
                    label={__("Open Link in New Tab", "my-custom-block")}
                    help={__(
                      "Enable to open the title link in a new browser tab.",
                      "my-custom-block"
                    )}
                    checked={props.item.newTab}
                    onChange={(isChecked: boolean) => {
                      props.updateItem({ ...props.item, newTab: isChecked });
                    }}
                    __nextHasNoMarginBottom
                  />
                </>
              )}
            />
          </PanelBody>
          <PanelBody title="Footer Navigation" initialOpen={false}>
            <Repeater
              attributes={attributes}
              setAttributes={setAttributes}
              attributesKey={"footer_navbar_links"}
              initialItem={initialLink}
              renderItem={(
                props: ItemProps<AttributesI, "footer_navbar_links", LinkI>
              ) => (
                <>
                  <TextControl
                    value={props.item.text}
                    label="Link Text"
                    help="Link`s Text visible on site"
                    onChange={(value) => {
                      props.updateItem({ ...props.item, text: value });
                    }}
                    __next40pxDefaultSize
                    __nextHasNoMarginBottom
                  />
                  <TextControl
                    value={props.item.url}
                    label={__("Link URL", "my-custom-block")}
                    help={__(
                      "f.e `/about` or  `https://google.com`",
                      "my-custom-block"
                    )}
                    onChange={(value) => {
                      props.updateItem({ ...props.item, url: value });
                    }}
                    __next40pxDefaultSize
                    __nextHasNoMarginBottom
                  />
                  <ToggleControl
                    label={__("Open Link in New Tab", "my-custom-block")}
                    help={__(
                      "Enable to open the title link in a new browser tab.",
                      "my-custom-block"
                    )}
                    checked={props.item.newTab}
                    onChange={(isChecked: boolean) => {
                      props.updateItem({ ...props.item, newTab: isChecked });
                    }}
                    __nextHasNoMarginBottom
                  />
                </>
              )}
            />
          </PanelBody>
          <PanelBody title="Modal Shortcode" initialOpen={false}>
            <TextControl
              value={attributes.modal_shortcode}
              onChange={(modal_shortcode) => {
                setAttributes({ modal_shortcode });
              }}
              label="Modal Shortcode"
              help="Insert additional custom elements with a WordPress shortcode. "
              __next40pxDefaultSize
              __nextHasNoMarginBottom
            />
          </PanelBody>
        </Panel>
      </InspectorControls>
      <InspectorControls group="styles">
        <Panel>
          {/* Dynamically generate PanelColorSettings for each attribute ending in "_colors" */}
          {colorKeys?.map((attributeKey) => (
            <GeneratePanelColorSettings
              key={attributeKey}
              attributes={attributes}
              setAttributes={setAttributes}
              attributeKey={attributeKey} // key is now correctly typed as ColorAttributeKeys
            />
          ))}
        </Panel>
      </InspectorControls>
      <div {...blockProps}>
        <ul className="shapes">
          <li></li>
          <li></li>
          <li></li>
          <li></li>
          <li></li>
          <li></li>
          <li></li>
          <li></li>
        </ul>
        <InnerBlocks orientation="horizontal" />
      </div>
    </>
  );
}

// We use the same generic type parameter K in the function definition.
