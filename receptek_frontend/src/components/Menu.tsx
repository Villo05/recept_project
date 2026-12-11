import { useEffect, useState } from "react";
import type { KategoriaType } from "../types/KategoriaType";
import { getKategoriak } from "../services/KategoriaService";

interface MenuProps {
  kivalasztottKatId: number | "";
  onValtozas: (katId: number | "") => void;
  osszesOpcio?: boolean;
}

function Menu({
  kivalasztottKatId,
  onValtozas,
  osszesOpcio = true,
}: MenuProps) {
  const [kategoriak, setKategoriak] = useState<KategoriaType[]>([]);

  useEffect(() => {
    getKategoriak().then(setKategoriak);
  }, []);

  return (
    <select
      value={kivalasztottKatId}
      onChange={(e) => {
        const ertek = e.target.value;
        onValtozas(ertek === "" ? "" : Number(ertek));
      }}
    >
      {osszesOpcio && <option value="">Összes kategória</option>}
      {kategoriak.map((kat) => (
        <option key={kat.id} value={kat.id}>
          {kat.nev}
        </option>
      ))}
    </select>
  );
}

export default Menu;
