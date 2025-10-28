export interface AttributesI {
  colors: ColorsI;
  links: LinkI[];
  logo: MediaI;
  searchPage: string;
}
export interface ColorsI {
  accent: string;
  background: string;
}

export interface LinkI {
  text: string;
  url: string;
  newTab: boolean;
  order: number;
}
export interface MediaI {
  media_id: number;
  alt: string;
}
