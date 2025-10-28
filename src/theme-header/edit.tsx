import { __ } from "@wordpress/i18n";

import { InspectorControls, useBlockProps, PanelColorSettings, MediaUploadCheck, MediaUpload } from "@wordpress/block-editor";
import { Panel, PanelBody, TextControl, RangeControl, RadioControl, ToggleControl, Button } from "@wordpress/components";
import { AttributesI, LinkI } from "./types";
import MainHeader from "../components/Settings/MainHeader";
import MainHeaderView from "../components/View/MainHeader";
import { CSSProperties, useEffect, useMemo } from "react";
import PostQuery from "../components/Settings/PostQuery";
import PostQueryView from "../components/View/PostQuery";
import AdvertPlaceNumber from "../components/Settings/AdvertPlaceNumber";
import AdvertList from "../components/View/AdvertList";
import SortableLinks from "../components/Settings/SortableLinks";
import Repeater, { ItemProps } from "../components/Settings/Repeater";
import { preventDefault } from "../helpers/prevent";
import MediaElement from "../components/Elements/MediaElement";

interface PropsI {
  attributes: AttributesI;
  setAttributes: (attributes: Partial<AttributesI>) => void;
}

export default function Edit({ attributes, setAttributes }: PropsI) {
  const blockProps = useBlockProps({
    style: {
      ["--accent-color"]: attributes.colors["accent"],
      ["--background-color"]: attributes.colors["background"],
    } as CSSProperties,
  });

  const initialLink: LinkI = {
    text: "Link",
    url: "#",
    newTab: false,
    order: attributes.links.length + 1,
  };
  const currentYear = new Date().getFullYear();
  return (
    <>
      <InspectorControls group="settings">
        <Panel>
          <PanelBody title={"Logo"} initialOpen={false}>
            <MediaUploadCheck>
              <MediaUpload
                value={attributes.logo.media_id}
                onSelect={(media) => {
                  setAttributes({
                    ...attributes,
                    logo: {
                      ...attributes.logo,
                      media_id: media.id,
                      alt: media.alt,
                    },
                  });
                }}
                allowedTypes={["image"]}
                render={({ open }) => {
                  if (attributes.logo.media_id) {
                    return (
                      <div
                        style={{
                          width: "100%",
                          backgroundColor: "#434343",
                          aspectRatio: "4/3",
                          position: "relative",
                          display: "grid",
                          placeContent: "center",
                        }}
                        onClick={open}
                      >
                        <MediaElement media_id={attributes.logo.media_id} className="image-contain px-2 py-2" />
                      </div>
                    );
                  } else {
                    return (
                      <Button variant="secondary" onClick={open} className="w-full" icon={"images-alt"}>
                        {"Wybierz obraz"}
                      </Button>
                    );
                  }
                }}
              />
            </MediaUploadCheck>
          </PanelBody>
          <PanelBody title="Linki" initialOpen={false}>
            <Repeater
              attributes={attributes}
              setAttributes={setAttributes}
              attributesKey={"links"}
              initialItem={initialLink}
              renderItem={(props: ItemProps<AttributesI, "links", LinkI>) => (
                <>
                  <TextControl
                    value={props.item.text}
                    label="Link Text"
                    help="Link`s Text visible on site"
                    onChange={(value) => {
                      const newLinks = attributes.links.map((lnk) => {
                        if (lnk.order === props.item.order) {
                          return {
                            ...lnk,
                            text: value,
                          };
                        }
                        return lnk;
                      });
                      props.updateItem({ ...props.item, text: value });
                    }}
                    __next40pxDefaultSize
                    __nextHasNoMarginBottom
                  />
                  <TextControl
                    value={props.item.url}
                    label={__("Link URL", "my-custom-block")}
                    help={__("f.e `/about` or  `https://google.com`", "my-custom-block")}
                    onChange={(value) => {
                      props.updateItem({ ...props.item, url: value });
                    }}
                    __next40pxDefaultSize
                    __nextHasNoMarginBottom
                  />
                  <ToggleControl
                    label={__("Open Link in New Tab", "my-custom-block")}
                    help={__("Enable to open the title link in a new browser tab.", "my-custom-block")}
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
          <PanelBody title="Link Wyszukiwania">
            <TextControl
              value={attributes.searchPage}
              onChange={(value) => {
                setAttributes({
                  ...attributes,
                  searchPage: value,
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
                label: __("Text"),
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
        <div className="container header-areas ">
          <MediaElement media_id={attributes.logo.media_id} className="brand" />
          <div className="flex gap-3 items-center">
            {attributes.links?.map((link: LinkI, index: number) => (
              <a className="text-sm" href={link.url} key={index} onClick={preventDefault}>
                {link.text}
              </a>
            ))}
          </div>
        </div>
      </section>
    </>
  );
}
