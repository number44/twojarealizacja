import { MouseEvent } from "react";

export function preventDefault<T extends MouseEvent | Event | KeyboardEvent>(e: T) {
  e.preventDefault();
}
export function stopPropagation<T extends MouseEvent | Event | KeyboardEvent>(e: T) {
  e.stopPropagation();
}
export function preventAll<T extends MouseEvent | Event | KeyboardEvent>(e: T) {
  e.preventDefault();
  e.stopPropagation();
}
