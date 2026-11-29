import type { ReactNode } from "react";
import { Link } from "react-router-dom";
import { CarFront, Gauge, Fuel, Users, Settings2, ArrowRight } from "lucide-react";
import type { Car } from "../types";

export const money = (n: number) => new Intl.NumberFormat("id-ID", {
  style: "currency", currency: "IDR", maximumFractionDigits: 0
}).format(n);

export function SectionTitle({ eyebrow, title, description }: { eyebrow?: string; title: string; description?: string }) {
  return <div className="mb-7"><p className="eyebrow">{eyebrow}</p><h2 className="section-title">{title}</h2>{description && <p className="muted mt-2">{description}</p>}</div>;
}

export function StatusPill({ status }: { status: string }) {
  const cls = ["Available", "Paid", "Confirmed", "Completed", "Approved"].includes(status) ? "status-good"
    : ["Pending", "Pending Verification", "Requested", "Booked"].includes(status) ? "status-warn"
    : ["Rejected", "Cancelled", "Maintenance", "Sold Out"].includes(status) ? "status-bad" : "status-neutral";
  return <span className={`status ${cls}`}>{status}</span>;
}

export function CarCard({ car }: { car: Car }) {
  const unavailable = car.status !== "Available";
  return <article className="car-card">
    <div className="car-image-wrap">
      <img src={car.image} alt={car.name} className="car-image" />
      <span className="image-tag">{car.category}</span>
      <span className="image-status"><StatusPill status={car.status} /></span>
    </div>
    <div className="p-5">
      <div className="flex justify-between items-start gap-3"><div><h3 className="font-bold text-lg text-ink">{car.name}</h3><p className="text-sm muted">{car.year} · {car.brand}</p></div><span className="text-xs font-semibold text-slate-500">{car.transmission}</span></div>
      <div className="grid grid-cols-3 gap-2 my-4 text-xs text-slate-500">
        <span className="flex items-center gap-1"><Users size={14}/>{car.seats} kursi</span>
        <span className="flex items-center gap-1"><Fuel size={14}/>{car.fuel}</span>
        <span className="flex items-center gap-1"><Gauge size={14}/>{car.year}</span>
      </div>
      <div className="border-t border-slate-100 pt-4 flex justify-between items-end gap-2">
        <div><p className="text-xs muted">Mulai dari</p><p className="font-extrabold text-brand">{money(car.priceHour)}<span className="text-xs font-medium text-slate-500"> / jam</span></p><p className="text-xs text-slate-500">{money(car.priceDay)} / hari</p></div>
        <Link className={`btn ${unavailable ? "btn-disabled" : "btn-primary"} btn-sm`} to={`/cars/${car.id}`}>{unavailable ? "Detail" : "Pilih Mobil"} <ArrowRight size={15}/></Link>
      </div>
    </div>
  </article>;
}

export function StatCard({ label, value, note, icon, tone = "blue" }: { label: string; value: string; note: string; icon: ReactNode; tone?: string }) {
  return <div className="stat-card"><div className={`stat-icon ${tone}`}>{icon}</div><p className="muted text-sm mt-4">{label}</p><p className="text-2xl font-extrabold text-ink mt-1">{value}</p><p className="text-xs muted mt-1">{note}</p></div>;
}

export function EmptyState({ title, description }: { title: string; description: string }) {
  return <div className="empty-state"><CarFront size={30}/><h3 className="font-bold mt-3">{title}</h3><p className="muted text-sm mt-1">{description}</p></div>;
}

export function Field({ label, children }: { label: string; children: ReactNode }) {
  return <label className="field"><span>{label}</span>{children}</label>;
}
