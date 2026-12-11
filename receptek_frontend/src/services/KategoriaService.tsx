import type { KategoriaType } from "../types/KategoriaType";

const API_URL = "http://localhost:8000/api/kategoriak";

export async function getKategoriak(): Promise<KategoriaType[]> {
  return fetch(API_URL).then((response) => {
    if (!response.ok) {
      throw new Error("Failed to fetch products");
    }

    return response.json() as Promise<KategoriaType[]>;
  });
}
