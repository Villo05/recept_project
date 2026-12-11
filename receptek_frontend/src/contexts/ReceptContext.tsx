import { createContext, useContext, useState, useEffect } from "react";
import type { ReactNode } from "react";
import type { ReceptType } from "../types/ReceptType";
import { getReceptek } from "../services/ReceptService";

interface ReceptContextType {
  recept: ReceptType[];
  load: boolean;
  error: string | null;
}

const ReceptContext = createContext<ReceptContextType | undefined>(undefined);

export function ReceptProvider({ children }: { children: ReactNode }) {
  const [recept, setRecept] = useState<ReceptType[]>([]);
  const [load, setLoad] = useState(true);
  const [error, setError] = useState<string | null>(null);

  useEffect(() => {
    getReceptek()
      .then((data) => {
        setRecept(data);
        setError(null);
      })
      .catch(() => {
        setError("Nem sikerült betölteni a recepteket");
      })
      .finally(() => {
        setLoad(false);
      });
  }, []);

  return (
    <ReceptContext.Provider value={{ recept, load, error }}>
      {children}
    </ReceptContext.Provider>
  );
}

export function useReceptContext() {
  const context = useContext(ReceptContext);

  if (context === undefined) {
    throw new Error("Csak Provideren belül használható!");
  }

  return context;
}
