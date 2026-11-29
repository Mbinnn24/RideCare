import { useMemo, useState } from "react";
import { Link, useNavigate } from "react-router-dom";
import { CarFront, Users, CalendarCheck, Wallet, Plus, Pencil, Trash2, Check, X, Search, MapPin, Navigation, MessageCircle, Send, RefreshCcw, CreditCard, Clock3 } from "lucide-react";
import { useApp } from "../context/AppContext";
import { EmptyState, Field, money, SectionTitle, StatCard, StatusPill } from "../components/UI";
import type { Car, CarStatus, BookingStatus, PaymentStatus } from "../types";


export function AdminLoginPage() {
  const navigate = useNavigate();
  const [email,setEmail] = useState("");
  const [password,setPassword] = useState("");
  const [error,setError] = useState("");
  const submit = () => {
    // Kredensial contoh untuk prototype lokal, bukan untuk produksi.
    if (email.trim().toLowerCase() !== "admin@ridecare.test" || password !== "Admin123!") {
      setError("Email atau password admin tidak sesuai.");
      return;
    }
    localStorage.setItem("rc_user_role", "admin");
    localStorage.setItem("rc_user_email", email.trim());
    navigate("/admin");
  };
  return <section className="auth-wrap"><div className="auth-card"><div className="brand justify-center mb-7"><span className="brand-mark"><CarFront/></span><span>ride<span className="text-brand">care</span><small>ADMIN AREA</small></span></div><h1 className="text-2xl font-extrabold text-center">Login Administrator</h1><p className="muted text-sm text-center mt-2 mb-6">Halaman khusus pengelola Ride Care.</p><Field label="Email admin"><input type="email" value={email} onChange={e=>setEmail(e.target.value)} placeholder="Email admin"/></Field><Field label="Password"><input type="password" value={password} onChange={e=>setPassword(e.target.value)} placeholder="Password admin" onKeyDown={e=>e.key === "Enter" && submit()}/></Field>{error&&<p className="text-sm text-red-600 mt-3">{error}</p>}<button className="btn btn-primary w-full mt-5" onClick={submit}>Masuk ke Panel Admin</button><p className="text-xs muted mt-4">Akun demo lokal: admin@ridecare.test / Admin123!</p><Link to="/" className="block text-sm text-center text-brand font-bold mt-5">Kembali ke website</Link></div></section>;
}

export function AdminDashboardPage() {
  const { cars, bookings } = useApp();
  const revenue = bookings.filter(b=>b.paymentStatus==="Paid").reduce((s,b)=>s+b.total,0);
  return <><SectionTitle eyebrow="OVERVIEW" title="Dashboard Admin" description="Ringkasan aktivitas operasional Ride Care."/><div className="grid sm:grid-cols-2 xl:grid-cols-4 gap-4"><StatCard label="Total kendaraan" value={String(cars.length)} note="Seluruh unit terdaftar" icon={<CarFront/>}/><StatCard label="Booking masuk" value={String(bookings.length)} note="Total pesanan pelanggan" icon={<CalendarCheck/>} tone="purple"/><StatCard label="Menunggu verifikasi" value={String(bookings.filter(b=>b.paymentStatus==="Pending Verification").length)} note="Perlu tindakan admin" icon={<Clock3/>} tone="orange"/><StatCard label="Pendapatan terverifikasi" value={money(revenue)} note="Dari pembayaran berhasil" icon={<Wallet/>} tone="green"/></div><div className="grid xl:grid-cols-3 gap-5 mt-6"><div className="admin-panel xl:col-span-2"><div className="flex justify-between items-center mb-5"><h3 className="font-bold">Booking terbaru</h3><Link to="/admin/bookings" className="text-brand text-sm font-semibold">Lihat semua</Link></div><div className="table-wrap"><table><thead><tr><th>ID</th><th>Pelanggan</th><th>Kendaraan</th><th>Total</th><th>Status</th></tr></thead><tbody>{bookings.slice(0,5).map(b=><tr key={b.id}><td>{b.id}</td><td>{b.customer}</td><td>{b.carName}</td><td>{money(b.total)}</td><td><StatusPill status={b.status}/></td></tr>)}</tbody></table></div></div><div className="admin-panel"><h3 className="font-bold mb-5">Kondisi armada</h3>{["Available","Booked","Rented","Sold Out","Maintenance"].map(s=><div className="fleet-count" key={s}><span>{s}</span><b>{cars.filter(c=>c.status===s).length}</b></div>)}</div></div></>;
}

export function AdminCarsPage() {
  const { cars, setCars } = useApp();
  const empty: Car = {id:0,name:"",brand:"",category:"MPV",year:2025,seats:7,transmission:"Automatic",fuel:"Bensin",priceHour:50000,priceDay:500000,status:"Available",image:"https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&w=1000&q=80",description:""};
  const [form,setForm] = useState<Car>(empty);
  const [editing,setEditing] = useState(false);
  const [show,setShow] = useState(false);
  const update = (key:keyof Car,value:any) => setForm(p=>({...p,[key]:value}));
  const save = () => {
    if(!form.name.trim()) return alert("Nama mobil wajib diisi.");
    if(editing) setCars(p=>p.map(c=>c.id===form.id?form:c));
    else setCars(p=>[{...form,id:Math.max(0,...p.map(c=>c.id))+1},...p]);
    setShow(false); setForm(empty); setEditing(false);
  };
  const edit = (car:Car) => {setForm(car);setEditing(true);setShow(true);};
  return <><div className="flex flex-wrap justify-between items-end gap-3 mb-6"><SectionTitle eyebrow="INVENTORY" title="Manajemen Mobil" description="Tambah, ubah, hapus kendaraan, dan atur tarif penyewaan."/><button className="btn btn-primary" onClick={()=>{setForm(empty);setEditing(false);setShow(true)}}><Plus size={17}/> Tambah Mobil</button></div>{show&&<div className="form-card mb-6"><div className="flex justify-between mb-5"><h3 className="font-bold text-lg">{editing?"Edit kendaraan":"Tambah kendaraan"}</h3><button onClick={()=>setShow(false)}><X/></button></div><div className="grid md:grid-cols-2 xl:grid-cols-3 gap-4"><Field label="Nama mobil"><input value={form.name} onChange={e=>update("name",e.target.value)}/></Field><Field label="Merek"><input value={form.brand} onChange={e=>update("brand",e.target.value)}/></Field><Field label="Kategori"><select value={form.category} onChange={e=>update("category",e.target.value)}><option>MPV</option><option>SUV</option><option>City Car</option><option>Hatchback</option></select></Field><Field label="Tahun"><input type="number" value={form.year} onChange={e=>update("year",Number(e.target.value))}/></Field><Field label="Kapasitas kursi"><input type="number" value={form.seats} onChange={e=>update("seats",Number(e.target.value))}/></Field><Field label="Transmisi"><select value={form.transmission} onChange={e=>update("transmission",e.target.value)}><option>Manual</option><option>Automatic</option></select></Field><Field label="Bahan bakar"><select value={form.fuel} onChange={e=>update("fuel",e.target.value)}><option>Bensin</option><option>Diesel</option><option>Hybrid</option><option>Electric</option></select></Field><Field label="Harga per jam (Rp)"><input type="number" value={form.priceHour} onChange={e=>update("priceHour",Number(e.target.value))}/></Field><Field label="Harga per hari (Rp)"><input type="number" value={form.priceDay} onChange={e=>update("priceDay",Number(e.target.value))}/></Field><Field label="Status"><select value={form.status} onChange={e=>update("status",e.target.value as CarStatus)}>{["Available","Booked","Rented","Sold Out","Maintenance"].map(s=><option key={s}>{s}</option>)}</select></Field><Field label="URL foto"><input value={form.image} onChange={e=>update("image",e.target.value)}/></Field><Field label="Deskripsi"><input value={form.description} onChange={e=>update("description",e.target.value)}/></Field></div><div className="flex gap-2 mt-5"><button className="btn btn-primary" onClick={save}>Simpan Mobil</button><button className="btn btn-outline" onClick={()=>setShow(false)}>Batal</button></div></div>}<div className="admin-panel"><div className="table-wrap"><table><thead><tr><th>Kendaraan</th><th>Kategori</th><th>Tarif / jam</th><th>Tarif / hari</th><th>Status</th><th>Aksi</th></tr></thead><tbody>{cars.map(c=><tr key={c.id}><td><div className="flex items-center gap-3"><img className="table-car" src={c.image} alt=""/><div><b>{c.name}</b><p className="muted text-xs">{c.year} · {c.brand}</p></div></div></td><td>{c.category}</td><td>{money(c.priceHour)}</td><td>{money(c.priceDay)}</td><td><select className="status-select" value={c.status} onChange={e=>setCars(p=>p.map(x=>x.id===c.id?{...x,status:e.target.value as CarStatus}:x))}>{["Available","Booked","Rented","Sold Out","Maintenance"].map(s=><option key={s}>{s}</option>)}</select></td><td><div className="flex gap-2"><button className="action-btn" onClick={()=>edit(c)} title="Edit"><Pencil size={16}/></button><button className="action-btn danger" onClick={()=>{if(confirm("Hapus kendaraan ini?"))setCars(p=>p.filter(x=>x.id!==c.id))}} title="Hapus"><Trash2 size={16}/></button></div></td></tr>)}</tbody></table></div></div></>;
}

export function AdminBookingsPage() {
  const { bookings, setBookings } = useApp();
  const change = (id:string,status:BookingStatus) => setBookings(p=>p.map(b=>b.id===id?{...b,status}:b));
  return <><SectionTitle eyebrow="RESERVATIONS" title="Manajemen Booking" description="Periksa jadwal, data pelanggan, dan konfirmasi pemesanan."/><div className="admin-panel"><div className="table-wrap"><table><thead><tr><th>ID Booking</th><th>Pelanggan</th><th>Mobil</th><th>Jadwal</th><th>Durasi</th><th>Total</th><th>Status</th><th>Aksi</th></tr></thead><tbody>{bookings.map(b=><tr key={b.id}><td className="font-semibold">{b.id}</td><td>{b.customer}<p className="muted text-xs">{b.phone}</p></td><td>{b.carName}</td><td>{new Date(b.start).toLocaleString("id-ID")}</td><td>{b.duration} {b.rentalType==="hour"?"jam":"hari"}</td><td>{money(b.total)}</td><td><StatusPill status={b.status}/></td><td><select className="status-select" value={b.status} onChange={e=>change(b.id,e.target.value as BookingStatus)}>{["Pending","Confirmed","Ongoing","Completed","Cancelled"].map(s=><option key={s}>{s}</option>)}</select></td></tr>)}</tbody></table>{!bookings.length&&<EmptyState title="Belum ada booking" description="Pesanan pelanggan akan muncul di sini."/>}</div></div></>;
}

export function AdminPaymentsPage() {
  const { bookings, setBookings } = useApp();
  const verify = (id:string,ok:boolean) => setBookings(p=>p.map(b=>b.id===id?{...b,paymentStatus:ok?"Paid":"Rejected",status:ok?"Confirmed":"Cancelled"}:b));
  const pending = bookings.filter(b=>b.paymentStatus==="Pending Verification"||b.paymentStatus==="Unpaid");
  return <><SectionTitle eyebrow="PAYMENT CONTROL" title="Verifikasi Pembayaran" description="Periksa metode dan status pembayaran sebelum mengonfirmasi booking."/><div className="space-y-4">{pending.map(b=><div className="admin-panel flex flex-wrap items-center gap-5" key={b.id}><div className="grow min-w-[180px]"><p className="text-xs muted">{b.id}</p><h3 className="font-bold mt-1">{b.customer}</h3><p className="text-sm muted">{b.carName} · {b.paymentMethod}</p></div><div><p className="text-xs muted">Total pembayaran</p><b>{money(b.total)}</b></div><div><StatusPill status={b.paymentStatus}/></div><div className="flex gap-2"><button className="btn btn-primary btn-sm" onClick={()=>verify(b.id,true)}><Check size={15}/> Berhasil</button><button className="btn btn-danger btn-sm" onClick={()=>verify(b.id,false)}><X size={15}/> Tolak</button></div></div>)}{!pending.length&&<EmptyState title="Tidak ada pembayaran tertunda" description="Semua pembayaran yang masuk sudah diproses."/>}</div></>;
}

export function AdminTransactionsPage() {
  const { bookings } = useApp();
  return <><SectionTitle eyebrow="FINANCE" title="Transaksi" description="Daftar transaksi dan pendapatan yang telah diverifikasi."/><div className="admin-panel"><div className="table-wrap"><table><thead><tr><th>ID</th><th>Pelanggan</th><th>Mobil</th><th>Metode</th><th>Total</th><th>Pembayaran</th><th>Tanggal</th></tr></thead><tbody>{bookings.map(b=><tr key={b.id}><td>{b.id}</td><td>{b.customer}</td><td>{b.carName}</td><td>{b.paymentMethod}</td><td>{money(b.total)}</td><td><StatusPill status={b.paymentStatus}/></td><td>{b.createdAt}</td></tr>)}</tbody></table></div></div></>;
}

export function AdminRefundsPage() {
 const {refunds,setRefunds,setBookings}=useApp();
 const update=(id:string,status:"Approved"|"Rejected")=>{const item=refunds.find(r=>r.id===id);if(!item)return;setRefunds(p=>p.map(r=>r.id===id?{...r,status}:r));if(status==="Approved")setBookings(p=>p.map(b=>b.id===item.bookingId?{...b,paymentStatus:"Refunded"}:b));};
 return <><SectionTitle eyebrow="CUSTOMER CARE" title="Manajemen Refund" description="Tinjau pengajuan refund yang dikirim pelanggan. Persetujuan di sini memperbarui status transaksi, bukan mengirim dana otomatis."/><div className="space-y-4">{refunds.map(r=><div className="admin-panel flex flex-wrap items-center gap-4" key={r.id}><div className="grow"><p className="text-xs muted">{r.id} · {r.bookingId}</p><h3 className="font-bold mt-1">{r.customer}</h3><p className="text-xs muted">{r.customerEmail}</p><p className="text-sm muted">{r.reason}</p></div><StatusPill status={r.status}/>{r.status==="Requested"&&<><button className="btn btn-primary btn-sm" onClick={()=>update(r.id,"Approved")}>Setujui</button><button className="btn btn-danger btn-sm" onClick={()=>update(r.id,"Rejected")}>Tolak</button></>}</div>)}{!refunds.length&&<EmptyState title="Belum ada refund" description="Pengajuan refund pelanggan akan tampil di sini."/>}</div><p className="text-xs muted mt-4">Status persetujuan tersimpan pada prototype browser. Transfer dana tetap harus diproses melalui bank/payment gateway.</p></>;
}
export function AdminChatPage() {
 const {messages,setMessages,accounts}=useApp();const [selected,setSelected]=useState("");const [text,setText]=useState("");
 const participants=Array.from(new Set(messages.map(m=>m.customerEmail).filter(Boolean)));
 const active=selected||participants[0]||"";const account=accounts.find(a=>a.email===active);const thread=messages.filter(m=>m.customerEmail===active);
 const send=()=>{if(!text.trim()||!active)return;setMessages(p=>[...p,{id:Date.now(),from:"admin",text:text.trim(),time:new Date().toLocaleString("id-ID"),customerEmail:active}]);setText("");};
 return <><SectionTitle eyebrow="CUSTOMER SUPPORT" title="Chat Pelanggan" description="Pilih pelanggan untuk membuka percakapan pribadi. Balasan hanya masuk ke akun yang dipilih."/><div className="grid md:grid-cols-[260px_1fr] gap-4"><div className="admin-panel"><h3 className="font-bold mb-3">Daftar percakapan</h3>{participants.map(email=><button key={email} onClick={()=>setSelected(email)} className={`block w-full text-left rounded-lg p-3 mb-2 ${active===email?"bg-emerald-50 border border-emerald-200":"bg-slate-50"}`}><b className="block text-sm">{accounts.find(a=>a.email===email)?.name||email}</b><span className="text-xs muted">{email}</span></button>)}{!participants.length&&<p className="text-sm muted">Belum ada pesan dari pelanggan.</p>}</div><div className="chat-panel"><div className="chat-header"><div className="avatar">{account?.name?.[0]||"P"}</div><div><b>{account?.name||active||"Pilih pelanggan"}</b><p className="text-xs text-slate-400">{active}</p></div></div><div className="chat-messages">{thread.map(m=><div key={m.id} className={`message-row ${m.from==="admin"?"mine":""}`}><div className="message-bubble">{m.text}<small>{m.from==="admin"?"Admin":"Pelanggan"} · {m.time}</small></div></div>)}</div><div className="chat-compose"><input value={text} disabled={!active} onChange={e=>setText(e.target.value)} onKeyDown={e=>e.key==="Enter"&&send()} placeholder="Balas pesan pelanggan..."/><button disabled={!active} className="btn btn-primary" onClick={send}><Send size={17}/></button></div></div></div></>;
}

export function AdminTrackingPage() {
  const { cars } = useApp();
  const tracked = cars.filter(c=>c.status==="Rented"||c.status==="Booked");
  return <><SectionTitle eyebrow="FLEET OPERATIONS" title="Fleet Tracking" description="Daftar kendaraan yang sedang disewa. Pelacakan koordinat langsung belum aktif karena memerlukan perangkat GPS dan API."/><div className="tracking-layout"><div className="map-placeholder"><div className="map-grid"></div><div className="map-pin pin-one"><MapPin/></div><div className="map-pin pin-two"><MapPin/></div><div className="map-label label-one">Kendaraan A</div><div className="map-label label-two">Kendaraan B</div><div className="map-center-note"><Navigation size={18}/> Peta tracking demo</div></div><div className="admin-panel"><h3 className="font-bold mb-4">Kendaraan dipantau</h3>{tracked.map(c=><div className="tracking-car" key={c.id}><img src={c.image} alt=""/><div className="grow"><b>{c.name}</b><p className="text-xs muted">ID Kendaraan: RC-CAR-{c.id}</p><StatusPill status={c.status}/></div></div>)}{!tracked.length&&<EmptyState title="Tidak ada kendaraan aktif" description="Kendaraan yang sedang booking atau disewa akan tampil di sini."/>}<p className="text-xs muted mt-4">Koordinat pada tampilan peta belum berasal dari GPS nyata.</p></div></div></>;
}
