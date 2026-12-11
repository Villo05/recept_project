import type { ReceptType } from "../types/ReceptType";

const API_URL = "http://localhost:8000/api/receptek";

export type NewReceptType = Omit<ReceptType, "id">;

export async function getReceptek(): Promise<ReceptType[]> {
  return fetch(API_URL).then((response) => {
    if (!response.ok) {
      throw new Error("Failed to fetch receptek");
    }

    return response.json() as Promise<ReceptType[]>;
  });
}

export async function createRecept(
  ujRecept: NewReceptType,
): Promise<ReceptType> {
  return fetch(API_URL, {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
      Accept: "application/json",
    },
    body: JSON.stringify(ujRecept),
  }).then((response) => {
    if (!response.ok) {
      throw new Error("Failed to create recept");
    }

    return response.json() as Promise<ReceptType>;
  });
}

export async function deleteRecept(id: number): Promise<void> {
  return fetch(`${API_URL}/${id}`, {
    method: "DELETE",
    headers: {
      Accept: "application/json",
    },
  }).then((response) => {
    if (!response.ok) {
      throw new Error("Failed to delete recept");
    }
  });
}
