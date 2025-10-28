import { __ } from "@wordpress/i18n";
import {
  useBlockProps,
  InnerBlocks,
  store as blockEditorStore,
  MediaUploadCheck,
  MediaUpload,
  InspectorControls,
  PanelColorSettings,
} from "@wordpress/block-editor";
import { type AttributesI } from "./types";
import {
  Button,
  CheckboxControl,
  ColorPicker,
  Panel,
  PanelBody,
  RadioControl,
  TextControl,
  ToggleControl,
} from "@wordpress/components";
import { layout, plus } from "@wordpress/icons";
import { useEffect, useRef, useState } from "react";
import { useSelect, useDispatch } from "@wordpress/data";
import {
  type BlockAttributes,
  type BlockEditProps,
  createBlock,
} from "@wordpress/blocks";
import MediaElement from "../components/Elements/MediaElement";
// import Repeater from "../components/Settings/Repeater";
import RepeaterElement from "../components/Settings/RepeaterElement";

import Repeater from "../components/CustomRepeater";
import {
  type ItemProps,
  type ControlProps,
} from "../components/CustomRepeater"; // Import types from Repeater

interface PropsI {
  attributes: AttributesI;
  clientId: string;
  setAttributes: (attrs: Partial<AttributesI>) => void;
}

// Keeping this function even though it wasn't used in the original export

export default function Edit({ attributes, setAttributes, clientId }: PropsI) {
  const blockProps = useBlockProps();

  const { insertBlock } = useDispatch(blockEditorStore);

  // Get the inner blocks of this parent block

  // Define the allowed blocks

  return (
    <>
      <InspectorControls group="settings">
        <Panel>
          <PanelBody title="Shortcode" initialOpen={false}>
            <TextControl
              label="Shortcode"
              value={attributes.shortcode}
              onChange={(value) => {
                setAttributes({
                  shortcode: value,
                });
              }}
            />
          </PanelBody>
        </Panel>
      </InspectorControls>
      <InspectorControls group="styles">
        <Panel>
          <PanelColorSettings
            title="Colors"
            initialOpen={false}
            colorSettings={[
              {
                color: attributes.colors.accent,
                onChange: (newColor) =>
                  setAttributes({
                    colors: {
                      ...attributes.colors,
                      accent: newColor ? newColor : "#bb0b00",
                    },
                  }),
                label: __("Accent Color", "base-theme"),
              },
              {
                color: attributes.colors.background,
                onChange: (newColor) =>
                  setAttributes({
                    colors: {
                      ...attributes.colors,
                      background: newColor ? newColor : "#bb0b00",
                    },
                  }),
                label: __("Background Color", "base-theme"),
              },
            ]}
          />
        </Panel>
      </InspectorControls>
      <div {...blockProps}>
        {/* Optional: Display current focus state for debugging/visibility */}
        Form
      </div>
    </>
  );
}

// Removed the original definition of renderCustomControls here to move it near the top
// and ensure it uses the correct generic types.
