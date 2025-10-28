export interface AttributesI {
  progress_colors: ColorI[];
  navbar_colors: ColorI[];
  global_colors: ColorI[];
  socials: SocialI;
  mobile_navbar_links: LinkI[];
  desktop_navbar_links: LinkI[];
  footer_navbar_links: LinkI[];
  footer_links: LinkI[];
  phone: PhoneI;
  modal_shortcode: string;
  scrollable_navigation: boolean;
}

interface PhoneI {
  tel: string;
  prefix: string;
}

export interface ColorI {
  label: string;
  slug: string;
  color: string;
}

export interface SocialI {
  facebook: string;
  instagram: string;
}
export interface LinkI {
  text: string;
  url: string;
  newTab: boolean;
  order: number;
}
export type ColorAttributeKeys =
  | "progress_colors"
  | "global_colors"
  | "navbar_colors";
