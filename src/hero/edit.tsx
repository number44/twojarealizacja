import { __ } from "@wordpress/i18n";
import {
  useBlockProps,
  InnerBlocks,
  // store as blockEditorStore, // Unused
  // MediaUploadCheck, // Unused
  // MediaUpload, // Unused
  InspectorControls,
  PanelColorSettings,
  MediaUploadCheck,
  MediaUpload,
  RichText,
} from "@wordpress/block-editor";
import {
  type AttributesI,
  type ColorAttributeKeys,
  type ImageI,
  type SortableImageI,
  type SortableTagI,
} from "./types";
import {
  Button,
  CheckboxControl,
  Panel,
  PanelBody,
  RadioControl,
  TextControl,
  ToggleControl,
} from "@wordpress/components";
import { useEffect, useMemo, type CSSProperties } from "react";
import ImageComponent from "../components/Elements/MediaElement";

import Repeater, { type ItemProps } from "../components/Settings/Repeater";

interface ColorSettingI {
  label: string;
  slug: string;
  color: string;
}

import { GeneratePanelColorSettings } from "./GeneratePanelColorSettings";
import SortableImagesWithText from "../components/Settings/SortableImagesWithText";

type ColorAttributes = {
  [K in ColorAttributeKeys]: ColorSettingI[];
};

type AttributesWithColors = AttributesI & ColorAttributes;
const initialImage = {
  media_id: 0,
  text: "",
  alt: "",
  order: 1,
};
const initialTag = {
  text: "",
  order: 1,
};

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
  const { button_colors = [] } = attributes;

  const allColors: ColorAttribute[] = [...(button_colors || [])];

  const customProperties = allColors.reduce(
    (styles: Record<string, string>, colorObj: ColorAttribute) => {
      if (colorObj && colorObj.slug && colorObj.color) {
        const cssVariableName = `--${colorObj.slug}-color`;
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

  useEffect(() => {
    console.log("wpApiSettings", JSON.parse(JSON.stringify(wpApiSettings)));
    // resources/index.ts

    // The imported 'styles' variable will now be the compiled CSS string

    function init(): void {
      // Use an explicit type assertion (as NodeListOf<HTMLElement>) or type parameter
      // to specify the type of elements in the NodeList, since they are treated as
      // potential targets for setAttribute and querySelector.
      const scrollers: NodeListOf<HTMLElement> =
        document.querySelectorAll(".scroller");

      // If a user hasn't opted in for reduced motion, then we add the animation
      if (!window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
        addAnimation(scrollers);
      }
    }

    function addAnimation(scrollers: NodeListOf<HTMLElement>): void {
      scrollers.forEach((scroller: HTMLElement) => {
        // add data-animated="true" to every `.scroller` on the page
        scroller.setAttribute("data-animated", "true");

        // Make an array from the elements within `.scroller-inner`
        // We use 'Element' as a general type for the result of querySelector,
        // which is then cast/checked to be an HTMLElement when necessary.
        const scrollerInner = scroller.querySelector(".scroller__inner");

        // Type checking: ensure scrollerInner is not null before proceeding
        if (scrollerInner instanceof HTMLElement) {
          // Get children and cast to an Array of HTMLElements for safer iteration
          const scrollerContent: HTMLElement[] = Array.from(
            scrollerInner.children
          ) as HTMLElement[];

          // For each item in the array, clone it
          // add aria-hidden to it
          // add it into the `.scroller-inner`
          scrollerContent.forEach((item: HTMLElement) => {
            // cloneNode(true) returns a Node, which is then cast to HTMLElement
            const duplicatedItem: HTMLElement = item.cloneNode(
              true
            ) as HTMLElement;
            duplicatedItem.setAttribute("aria-hidden", "true");
            scrollerInner.appendChild(duplicatedItem);
          });
        }
        // NOTE: A robust implementation might include error handling if scrollerInner is null
      });
    }
    document.addEventListener("DOMContentLoaded", init);

    init();
  }, []);
  return (
    <>
      <InspectorControls group="settings">
        <Panel>
          <PanelBody title="Logo" initialOpen={false}>
            <MediaUploadCheck>
              <MediaUpload
                onSelect={(media) => {
                  setAttributes({
                    ...attributes,
                    logo_image: {
                      ...attributes.logo_image,
                      media_id: +media.id,
                    },
                  });
                }}
                value={attributes.logo_image.media_id}
                render={({ open }) => {
                  if (attributes.logo_image.media_id) {
                    return (
                      <div style={imageWrapperStyles} onClick={open}>
                        <ImageComponent
                          media_id={attributes.logo_image.media_id}
                          alt={attributes.logo_image.alt}
                          style={imageStyles}
                        />
                      </div>
                    );
                  } else {
                    return (
                      <div onClick={open} style={imageWrapperStyles}>
                        <Button
                          className="components-panel__body__toggle"
                          icon={"images-alt"}
                          style={{ color: "#fff" }}
                        >
                          {"Wybierz obraz"}
                        </Button>
                      </div>
                    );
                  }
                }}
              />
            </MediaUploadCheck>
          </PanelBody>
          <PanelBody title="Tekst" initialOpen={false}>
            <TextControl
              value={attributes.content.title}
              onChange={(title) => {
                setAttributes({
                  ...attributes,
                  content: {
                    ...attributes.content,
                    title,
                  },
                });
              }}
              __next40pxDefaultSize
              __nextHasNoMarginBottom
              label="Tytuł"
              help="Tytuł strony"
            />
            <RichText
              value={attributes.content.subtitle}
              onChange={(value) => {
                setAttributes({
                  ...attributes,
                  content: {
                    ...attributes.content,
                    subtitle: value,
                  },
                });
              }}
            />
          </PanelBody>
          <PanelBody title="Zdjęcia" initialOpen={false}>
            <Repeater
              attributes={attributes}
              setAttributes={setAttributes}
              attributesKey={"sortable_images"}
              initialItem={initialImage}
              renderItem={(
                props: ItemProps<AttributesI, "sortable_images", SortableImageI>
              ) => (
                <>
                  <MediaUploadCheck>
                    <MediaUpload
                      onSelect={(media) => {
                        props.updateItem({ ...props.item, media_id: media.id });
                      }}
                      value={attributes.logo_image.media_id}
                      render={({ open }) => {
                        if (attributes.logo_image.media_id) {
                          return (
                            <div style={imageWrapperStyles} onClick={open}>
                              <ImageComponent
                                media_id={props.item.media_id}
                                alt={props.item.alt}
                                style={imageStyles}
                              />
                            </div>
                          );
                        } else {
                          return (
                            <div onClick={open} style={imageWrapperStyles}>
                              <Button
                                className="components-panel__body__toggle"
                                icon={"images-alt"}
                                style={{ color: "#fff" }}
                              >
                                {"Wybierz obraz"}
                              </Button>
                            </div>
                          );
                        }
                      }}
                    />
                  </MediaUploadCheck>
                </>
              )}
            />
          </PanelBody>
          <PanelBody title="Zajęcia" initialOpen={false}>
            <Repeater
              attributes={attributes}
              setAttributes={setAttributes}
              attributesKey={"sortable_tags"}
              initialItem={initialTag}
              renderItem={(
                props: ItemProps<AttributesI, "sortable_tags", SortableTagI>
              ) => (
                <>
                  <TextControl
                    value={props.item.text}
                    onChange={(value) => {
                      props.updateItem({ ...props.item, text: value });
                    }}
                    __next40pxDefaultSize
                    __nextHasNoMarginBottom
                  />
                </>
              )}
            />
          </PanelBody>
          <PanelBody title="Przycisk Pierwszy" initialOpen={false}>
            <div className="paper shadow px-2 py-2">
              <TextControl
                value={attributes.button_primary.text}
                label="Tekst"
                onChange={(text) => {
                  setAttributes({
                    ...attributes,
                    button_primary: {
                      ...attributes.button_primary,
                      text,
                    },
                  });
                }}
                help="tekst przycisku"
                __next40pxDefaultSize
                __nextHasNoMarginBottom
              />
              <TextControl
                label="link"
                help="link do strony"
                value={attributes.button_primary.url}
                onChange={(url) => {
                  setAttributes({
                    ...attributes,
                    button_primary: {
                      ...attributes.button_primary,
                      url,
                    },
                  });
                }}
                __next40pxDefaultSize
                __nextHasNoMarginBottom
              />
              <CheckboxControl
                label="Modal"
                checked={attributes.button_primary.modal}
                onChange={(value) => {
                  setAttributes({
                    ...attributes,
                    button_primary: {
                      ...attributes.button_primary,
                      modal: value,
                    },
                  });
                }}
                __nextHasNoMarginBottom
              />
            </div>
          </PanelBody>
          <PanelBody title="Przycisk Drugi" initialOpen={false}>
            <div className="paper shadow px-2 py-2">
              <TextControl
                value={attributes.button_secondary.text}
                label="Tekst"
                onChange={(text) => {
                  setAttributes({
                    ...attributes,
                    button_secondary: {
                      ...attributes.button_secondary,
                      text,
                    },
                  });
                }}
                help="tekst przycisku"
                __next40pxDefaultSize
                __nextHasNoMarginBottom
              />
              <TextControl
                label="link"
                help="link do strony"
                value={attributes.button_secondary.url}
                onChange={(url) => {
                  setAttributes({
                    ...attributes,
                    button_secondary: {
                      ...attributes.button_secondary,
                      url,
                    },
                  });
                }}
                __next40pxDefaultSize
                __nextHasNoMarginBottom
              />
              <CheckboxControl
                checked={attributes.button_secondary.modal}
                onChange={(value) => {
                  setAttributes({
                    ...attributes,
                    button_secondary: {
                      ...attributes.button_secondary,
                      modal: value,
                    },
                  });
                }}
                label="Modal"
                __nextHasNoMarginBottom
              />
            </div>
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
        <div className="container   hero-grid gap-2 ">
          <div className="left grid place-center">
            <div className="socials flex items-stretch">
              <a href="#" title="Facebook">
                <img
                  src={`${wpApiSettings.home_url}/wp-content/themes/twojarealizacja/assets/icons/facebook.svg`}
                  alt="Facebook"
                />
              </a>
              <a data-wp-bind--href="state.instagram_url" title="Instagram">
                <img
                  src={`${wpApiSettings.home_url}/wp-content/themes/twojarealizacja/assets/icons/instagram.svg`}
                  alt="Instagram"
                />
              </a>
            </div>
            <div className="call-to-action grid">
              <div className=" my-3">
                <div className="hero-logo">
                  <ImageComponent
                    media_id={attributes.logo_image.media_id}
                    alt={attributes.logo_image.alt}
                    className="image-cover"
                  />
                </div>
                <h1 className="hero-title fw-900 uppercase">
                  {attributes.content.title}
                </h1>
                <p className="hero-text text-md uppercase  my-3  text-grey">
                  {attributes.content.subtitle}
                </p>
                <div className="flex gap-3 py-3">
                  <a href="#">
                    <button className="button-primary button py-3">
                      <img
                        src={`${wpApiSettings.home_url}/wp-content/themes/twojarealizacja/assets/icons/phone.svg`}
                        alt="Kontakt"
                      />
                      <span className="fw-900 uppercase">
                        {attributes.button_primary.text}
                      </span>
                    </button>
                  </a>
                  <button
                    className="button-secondary button py-3 "
                    data-wp-on--click="actions.openModal"
                  >
                    <img
                      src={`${wpApiSettings.home_url}/wp-content/themes/twojarealizacja/assets/icons/form-icon.svg`}
                      alt={attributes.button_secondary.text}
                    />

                    <span className="fw-900 uppercase">
                      {attributes.button_secondary.text}
                    </span>
                  </button>
                </div>
              </div>
            </div>
          </div>
          <div className="right grid place-center  ">
            <div className="carousel-container">
              <div className="scroller" data-speed="fast">
                <ul className="tag-list scroller__inner">
                  {/* <?php foreach ($tags as $tag): ?>
							<li><?php echo $tag["text"] ?></li>
						<?php endforeach; ?> */}
                  {(attributes.sortable_tags || [])
                    .sort((a, b) => a.order - b.order)
                    .map((tag, index) => (
                      <li key={index}>{tag.text}</li>
                    ))}
                </ul>
              </div>
              <div
                className="scroller"
                data-direction="right"
                data-speed="slow"
              >
                <div className="scroller__inner">
                  {attributes.sortable_images.map((image, index) => (
                    <div key={index} className="scorller__slide">
                      <ImageComponent
                        media_id={image.media_id}
                        alt={image.alt}
                        className="image-cover"
                      />
                    </div>
                  ))}
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </>
  );
}

// We use the same generic type parameter K in the function definition.
const imageWrapperStyles: CSSProperties = {
  width: "100%",
  backgroundColor: "#434343",
  aspectRatio: "4/3",
  position: "relative",
  display: "grid",
  placeContent: "center",
};

const imageStyles: CSSProperties = {
  width: "100",
  aspectRatio: "4/3",
  position: "absolute",
  inset: 0,
  objectFit: "cover",
  height: "100%",
};
