import { useState } from "react";
import { generateWorkout } from "../services/api";

export default function WorkoutModule() {
  const [form, setForm] = useState({});
  const [result, setResult] = useState("");

  const handleSubmit = async () => {
    const res = await generateWorkout(form);

    const text =
      res.data.candidates?.[0]?.content?.parts?.[0]?.text;

    setResult(text);
  };

  return (
    <div className="p-4 bg-white shadow rounded">
      <h2 className="font-bold">Workout Generator</h2>

      <input placeholder="Age" onChange={e => setForm({ ...form, age: e.target.value })} />
      <input placeholder="Weight" onChange={e => setForm({ ...form, weight: e.target.value })} />
      <input placeholder="Height" onChange={e => setForm({ ...form, height: e.target.value })} />
      <input placeholder="Goal" onChange={e => setForm({ ...form, goal: e.target.value })} />
      <input placeholder="Level" onChange={e => setForm({ ...form, level: e.target.value })} />
      <input placeholder="Days" onChange={e => setForm({ ...form, days: e.target.value })} />

      <button onClick={handleSubmit} className="bg-blue-500 text-white px-3 py-1 mt-2">
        Generate
      </button>

      <pre className="mt-2 whitespace-pre-wrap">{result}</pre>
    </div>
  );
}
