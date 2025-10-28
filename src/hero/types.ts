export interface AttributesI {
  button_colors: ColorI[];
  logo_image: ImageI;
  sortable_images: SortableImageI[];
  sortable_tags: SortableTagI[];
  button_primary: ButtonI;
  button_secondary: ButtonI;
  content: ContentI;
}
export interface ContentI {
  title: string;
  subtitle: string;
}
export interface ButtonI {
  url: string;
  text: string;
  modal: boolean;
}
export interface SortableTagI {
  text: string;
  order: number;
}
export interface ColorI {
  label: string;
  slug: string;
  color: string;
}
export interface ColorSettingI {
  label: string;
  slug: string;
  color: string;
}

export type ColorAttributeKeys = "button_colors";
export interface SortableImageI {
  media_id: number;
  text: string;
  alt: string;
  order: number;
}
export interface ImageI {
  media_id: number;
  text: string;
  alt: string;
  order_by: number;
}
