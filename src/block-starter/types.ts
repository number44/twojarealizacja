export interface AttributesI {
  identifier: string;
  colors: ColorsI;
}
export interface ColorsI {
  accent: string;
  background: string;
}

export interface TitleI {
  text: string;
  level: number;
  align: string;
  url: string;
  newTab: boolean;
}
