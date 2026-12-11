import type { ReceptType } from "../types/ReceptType";

interface ReceptProps {
  recept: ReceptType;
}

function Recept({ recept }: ReceptProps) {
  return (
    <div>
      <h2>{recept.nev}</h2>
      <img src={recept.kep_eleresi_ut} alt={recept.nev} />
      <p>{recept.leiras}</p>
    </div>
  );
}

export default Recept;
