import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout";
import { Head, router } from "@inertiajs/react";
import { Line, Bar } from "react-chartjs-2";
import React from "react";
import {
  Chart as ChartJS,
  CategoryScale,
  LinearScale,
  PointElement,
  LineElement,
  BarElement,
  Title,
  Tooltip,
  Legend
} from "chart.js";

ChartJS.register(
  CategoryScale,
  LinearScale,
  PointElement,
  LineElement,
  BarElement,
  Title,
  Tooltip,
  Legend
);

export default function Dashboard({
  perMachineWW,
  dailyMachine,
  machineStatus,
  weeklyDowntime,
  platformPerformance,
  modelDowntime,
  subCodeDowntime,
  filters,
  query
}) {

const colors = Array.from({ length: 500 }, (_, i) =>
  `hsl(${(i * 137.508) % 360}, 65%, 55%)`
);

  const getColor = (i) => colors[i % colors.length];

  const labels = [...new Set(machineStatus.map(d => `${d.ww} | ${d.date}`))];

  const statusCodes = [...new Set(machineStatus.map(d => d.status_code))];

datasets: statusCodes.flatMap((code, i) => [
  {
    label: `${code} - Percentage`,
    data: labels.map(label => {
      const row = machineStatus.find(
        d => `${d.ww} | ${d.date}` === label && d.status_code === code
      );
      return row ? row.percentage : null;
    }),
    borderColor: getColor(i),
    backgroundColor: getColor(i),
    tension: 0.4
  },
  {
    label: `${code} - OCC`,
    data: labels.map(label => {
      const row = machineStatus.find(
        d => `${d.ww} | ${d.date}` === label && d.status_code === code
      );
      return row ? row.occ : null;
    }),
    borderColor: getColor(i + 10),
    backgroundColor: getColor(i + 10),
    borderDash: [5,5],
    tension: 0.4
  }
])

  

  // LOCAL STATE FOR MULTI-FILTER SELECTIONS
  const [selectedFilters, setSelectedFilters] = React.useState({
  ww: [],
  date: [],
  factory: [],
  productline: [],
  platform: [],
  model: [],
  package: [],
  status_code: [],
  machine: [],
  sub_code: []
});

  const handleSelectChange = (name, e) => {
  const values = [...e.target.selectedOptions].map(option => option.value);
  setSelectedFilters(prev => ({
    ...prev,
    [name]: values
  }));

  // Optional: trigger filter to backend
  router.get(route("dashboard"), {
    ...query,
    [name]: values
  }, { preserveState: true, replace: true });
};
  // APPLY FILTERS ON BUTTON CLICK
  const applyFilters = () => {
    router.get(route("dashboard"), selectedFilters, { preserveState: true, replace: true });
  };

  const lineOptions = { responsive: true, plugins: { legend: { position: "right" } } };
  const barOptions = { responsive: true, plugins: { legend: { position: "right" } }, scales: { x: { stacked: true }, y: { stacked: true } } };

  const FilterSelect = ({ label, data, name }) => (
  <div>
    <label className="text-sm font-semibold">{label}</label>
    <select
      multiple
      className="border rounded w-full p-2 h-32"
      value={selectedFilters[name] || []}  // <-- ensure it's always an array
      onChange={(e) => handleSelectChange(name, e)}
    >
      {data.map(v => (
        <option key={v} value={v}>{v}</option>
      ))}
    </select>
  </div>
);

  return (
    <AuthenticatedLayout>
      <Head title="Dashboard" />
      <div className="p-6">
        <h1 className="text-2xl font-bold mb-6">📊 OEE Dashboard</h1>

        {/* FILTERS */}
        <div className="grid grid-cols-10 gap-4 mb-4">
          <FilterSelect label="WW" data={filters.ww} name="ww" />
          <FilterSelect label="Date" data={filters.date} name="date" />
          <FilterSelect label="Factory" data={filters.factory} name="factory" />
          <FilterSelect label="Product Line" data={filters.productline} name="productline" />
          <FilterSelect label="Platform" data={filters.platform} name="platform" />
          <FilterSelect label="Model" data={filters.model} name="model" />
          <FilterSelect label="Package" data={filters.package} name="package" />
          <FilterSelect label="Status Code" data={filters.status_code} name="status_code" />
          <FilterSelect label="Machine" data={filters.machine} name="machine" />
          <FilterSelect label="Sub Code" data={filters.sub_code} name="sub_code" />
        </div>

        {/* <button
          className="bg-blue-600 text-white px-4 py-2 rounded mb-6"
          onClick={applyFilters}
        >
          Apply Filters
        </button> */}

        {/* CHARTS */}
        <div className="grid grid-cols-1 gap-6">
          <div className="bg-white p-4 rounded shadow">
            <h2 className="font-bold mb-3">Per Machine Performance</h2>
            <Line
              options={lineOptions}
              data={{
                labels: [...new Set(perMachineWW.map(d => d.ww))],
                datasets: [...new Set(perMachineWW.map(d => d.machine))].map((machine, i) => ({
                  label: machine,
                  data: perMachineWW.filter(d => d.machine === machine).map(d => d.percentage),
                  borderColor: getColor(i),
                  backgroundColor: getColor(i),
                  tension: 0.1,
                  borderWidth: 1.5,      // kapal ng line
                  pointRadius: 1.3,      // laki ng point
                  pointHoverRadius: 5 // pag hover
                }))
              }}
            />
          </div>

          <div className="bg-white p-4 rounded shadow">
            <h2 className="font-bold mb-3">Daily Per Machine Performance</h2>
            <Line
              options={lineOptions}
              data={{
                labels: [...new Set(dailyMachine.map(d => d.date))],
                datasets: [...new Set(dailyMachine.map(d => d.machine))].map((machine, i) => ({
                  label: machine,
                  data: dailyMachine.filter(d => d.machine === machine).map(d => d.percentage),
                  borderColor: getColor(i),
                  backgroundColor: getColor(i),
                  tension: 0.1,
                  borderWidth: 1.5,      // kapal ng line
                  pointRadius: 1.3,      // laki ng point
                  pointHoverRadius: 5
                }))
              }}
            />
          </div>
        </div>

        <div className="grid grid-cols-1 gap-6 mt-6">
  <div className="bg-white p-4 rounded shadow">
    <h2 className="font-bold mb-3">Machine Status Code</h2>
    <Line
      options={{
        ...lineOptions,
        plugins: {
          legend: { position: "right" }
        },
        interaction: { mode: "index", intersect: false },
        stacked: false
      }}
      data={{
        labels: machineStatus.map(d => `${d.ww} | ${d.date} | ${d.status_code}`),
        datasets: [
          ...[...new Set(machineStatus.map(d => d.status_code))].flatMap(
            (code, i) => ([
              {
                label: `${code} - Percentage`,
                data: machineStatus
                  .filter(d => d.status_code === code)
                  .map(d => d.percentage),
                borderColor: getColor(i),
                backgroundColor: getColor(i),
                tension: 0.1,
                  borderWidth: 1.5,      // kapal ng line
                  pointRadius: 1.3,      // laki ng point
                  pointHoverRadius: 5
              },
              {
                label: `${code} - OCC`,
                data: machineStatus
                  .filter(d => d.status_code === code)
                  .map(d => d.occ),
                borderColor: getColor(i + 10), // shift color for second line
                backgroundColor: getColor(i + 10),
                borderDash: [5, 5], // dashed line for occ
                tension: 0.1,
                  borderWidth: 1.5,      // kapal ng line
                  pointRadius: 1.3,      // laki ng point
                  pointHoverRadius: 5
              }
            ])
          )
        ]
      }}
    />
  </div>
</div>

        {/* STACKED BARS */}
        <div className="grid grid-cols-2 gap-6 mt-6">
          <div className="bg-white p-4 rounded shadow">
            <h2 className="font-bold mb-3">Weekly Downtime Distribution</h2>
            <Bar
              options={barOptions}
              data={{
                labels: [...new Set(weeklyDowntime.map(d => d.ww))],
                datasets: [...new Set(weeklyDowntime.map(d => d.status_code))].map((code, i) => ({
                  label: code,
                  data: weeklyDowntime.filter(d => d.status_code === code).map(d => d.avg),
                  backgroundColor: getColor(i)
                }))
              }}
            />
          </div>

          <div className="bg-white p-4 rounded shadow">
            <h2 className="font-bold mb-3">Per Platform Performance</h2>
            <Bar
              options={barOptions}
              data={{
                labels: [...new Set(platformPerformance.map(d => d.platform))],
                datasets: [...new Set(platformPerformance.map(d => d.status_code))].map((code, i) => ({
                  label: code,
                  data: platformPerformance.filter(d => d.status_code === code).map(d => d.avg),
                  backgroundColor: getColor(i)
                }))
              }}
            />
          </div>

          <div className="bg-white p-4 rounded shadow">
            <h2 className="font-bold mb-3">Downtime Distribution Per Machine Model</h2>
            <Bar
              options={barOptions}
              data={{
                labels: [...new Set(modelDowntime.map(d => d.model))],
                datasets: [...new Set(modelDowntime.map(d => d.status_code))].map((code, i) => ({
                  label: code,
                  data: modelDowntime.filter(d => d.status_code === code).map(d => d.percentage),
                  backgroundColor: getColor(i)
                }))
              }}
            />
          </div>

          <div className="bg-white p-4 rounded shadow">
            <h2 className="font-bold mb-3">Machine Downtime Sub Code</h2>
            <Bar
              options={barOptions}
              data={{
                labels: [...new Set(subCodeDowntime.map(d => d.ww))],
                datasets: [...new Set(subCodeDowntime.map(d => d.sub_code))].map((code, i) => ({
                  label: code,
                  data: subCodeDowntime.filter(d => d.sub_code === code).map(d => d.percentage),
                  backgroundColor: getColor(i)
                }))
              }}
            />
          </div>
        </div>
      </div>
    </AuthenticatedLayout>
  );
}