import type { ReceptType } from "../types/ReceptType";
import ReceptSor from "./ReceptSor";
import { useReceptContext } from "../contexts/ReceptContext";

interface ReceptTablazatProps {
  onSelectRecept?: (recept: ReceptType) => void;
  kivalasztottKatId: number | "";
}

function ReceptTablazat({
  onSelectRecept,
  kivalasztottKatId,
}: ReceptTablazatProps) {
  const { recept, load, error } = useReceptContext();

  if (load) {
    return <p>Betöltés...</p>;
  }

  if (error) {
    return <p>{error}</p>;
  }

  const szurtReceptek =
    kivalasztottKatId === ""
      ? recept
      : recept.filter((r) => r.kat_id === kivalasztottKatId);

  return (
    <table>
      <thead>
        <tr>
          <th>Recept</th>
          <th>Kategória</th>
        </tr>
      </thead>
      <tbody>
        {szurtReceptek.map((r) => (
          <ReceptSor key={r.id} recept={r} onSelect={onSelectRecept} />
        ))}
      </tbody>
    </table>
  );
}

export default ReceptTablazat;
