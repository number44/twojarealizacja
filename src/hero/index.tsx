import { type BlockConfiguration, registerBlockType } from "@wordpress/blocks";

import "./style.scss";
import "./editor.scss";

import Edit from "./edit";
import metadata from "./block.json";
import { InnerBlocks } from "@wordpress/block-editor";

const data: any = metadata;
registerBlockType(data.name, {
  edit: Edit,
  // save: (props) => {
  //   return <InnerBlocks.Content />;
  // },
});
