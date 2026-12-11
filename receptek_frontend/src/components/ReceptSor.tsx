import type { ReceptType } from "../types/ReceptType";

interface ReceptProps {
  recept: ReceptType;
  onSelect?: (recept: ReceptType) => void;
}

function ReceptSor({ recept, onSelect }: ReceptProps) {
  return (
    <tr onClick={() => onSelect?.(recept)} style={{ cursor: "pointer" }}>
      <td>{recept.nev}</td>
      <td>{recept.kategoria_nev}</td>
    </tr>
  );
}

export default ReceptSor;
