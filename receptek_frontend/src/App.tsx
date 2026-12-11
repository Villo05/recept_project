import { useState } from "react";
import "./App.css";
import type { ReceptType } from "./types/ReceptType";
import ReceptTablazat from "./components/ReceptTablazat";
import Recept from "./components/Recept";
import Menu from "./components/Menu";

function App() {
  const [kivalasztottRecept, setKivalasztottRecept] =
    useState<ReceptType | null>(null);
  const [kivalasztottKatId, setKivalasztottKatId] = useState<number | "">("");

  return (
    <>
      <main>
        <h1>Receptkönyv</h1>
        <Menu
          kivalasztottKatId={kivalasztottKatId}
          onValtozas={setKivalasztottKatId}
        />
        <ReceptTablazat
          onSelectRecept={setKivalasztottRecept}
          kivalasztottKatId={kivalasztottKatId}
        />
        {kivalasztottRecept && <Recept recept={kivalasztottRecept} />}
      </main>
    </>
  );
}

export default App;
