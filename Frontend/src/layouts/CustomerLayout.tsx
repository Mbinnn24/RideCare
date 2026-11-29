import { Link, NavLink, Outlet, useNavigate, useLocation } from "react-router-dom";
import { CarFront, Menu, UserCircle, ChevronDown, LogOut, LayoutDashboard, MessageCircle, UserRound } from "lucide-react";
import { useState } from "react";

export default function CustomerLayout() {
  const [open, setOpen] = useState(false);
  const [accountOpen, setAccountOpen] = useState(false);
  const navigate = useNavigate();
  const location = useLocation();
  const isLoggedIn = localStorage.getItem("rc_user_role") === "customer";
  void location;
  const customerName = localStorage.getItem("rc_user_name") || "Pelanggan";
  const customerEmail = localStorage.getItem("rc_user_email") || "";
  const logout = () => {
    localStorage.removeItem("rc_user_role");
    localStorage.removeItem("rc_user_email");
    localStorage.removeItem("rc_user_name");
    setAccountOpen(false);
    setOpen(false);
    navigate("/");
  };
  const links = [
    ["/", "Beranda"], ["/cars", "Cari Mobil"], ["/my-bookings", "Penyewaan"], ["/transactions", "Transaksi"], ["/chat", "Bantuan"]
  ];
  return <div className="min-h-screen bg-white">
    <header className="customer-header">
      <div className="container-page flex items-center justify-between h-[76px]">
        <Link to="/" className="brand"><span className="brand-mark"><CarFront size={22}/></span><span>ride<span className="text-brand">care</span><small>DRIVE WITH CARE</small></span></Link>
        <nav className="hidden md:flex items-center gap-8">{links.map(([to, label]) => <NavLink key={to} to={to} end={to === "/"} className={({isActive}) => `nav-link ${isActive ? "active" : ""}`}>{label}</NavLink>)}</nav>
        <div className="hidden md:flex items-center gap-3">
          {isLoggedIn ? <div className="relative">
            <button type="button" onClick={() => setAccountOpen(!accountOpen)} aria-expanded={accountOpen} aria-label="Menu akun" className="flex items-center gap-2 rounded-full border border-slate-200 px-3 py-2 hover:bg-slate-50">
              <span className="flex h-9 w-9 items-center justify-center rounded-full bg-emerald-100 text-emerald-700"><UserRound size={19}/></span>
              <span className="max-w-[130px] text-left"><span className="block text-sm font-bold text-slate-800">{customerName}</span><span className="block max-w-[130px] truncate text-xs text-slate-500">Akun pelanggan</span></span>
              <ChevronDown size={16} className={`transition-transform ${accountOpen ? "rotate-180" : ""}`}/>
            </button>
            {accountOpen && <div className="absolute right-0 top-full z-50 mt-2 w-64 overflow-hidden rounded-xl border border-slate-200 bg-white py-2 shadow-xl">
              <div className="border-b border-slate-100 px-4 py-3"><p className="font-bold text-slate-800">{customerName}</p><p className="truncate text-xs text-slate-500">{customerEmail}</p></div>
              <Link onClick={() => setAccountOpen(false)} to="/customer" className="flex items-center gap-3 px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50"><LayoutDashboard size={17}/> Dashboard</Link>
              <Link onClick={() => setAccountOpen(false)} to="/profile" className="flex items-center gap-3 px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50"><UserCircle size={17}/> Profil Saya</Link>
              <div className="my-1 border-t border-slate-100"/>
              <button type="button" onClick={logout} className="flex w-full items-center gap-3 px-4 py-2.5 text-left text-sm font-semibold text-red-600 hover:bg-red-50"><LogOut size={17}/> Keluar</button>
            </div>}
          </div> : <><Link to="/login" className="btn btn-outline btn-sm">Masuk</Link><Link to="/register" className="btn btn-primary btn-sm">Daftar Akun</Link></>}
        </div>
        <button className="md:hidden icon-button" onClick={() => setOpen(!open)} aria-label="Buka menu"><Menu/></button>
      </div>
      {open && <div className="mobile-menu">{links.map(([to,label]) => <Link onClick={() => setOpen(false)} key={to} to={to}>{label}</Link>)}{isLoggedIn ? <><Link onClick={() => setOpen(false)} to="/customer">Dashboard</Link><Link onClick={() => setOpen(false)} to="/profile">Profil Saya</Link><Link onClick={() => setOpen(false)} to="/my-bookings">Penyewaan Saya</Link><Link onClick={() => setOpen(false)} to="/transactions">Riwayat Transaksi</Link><button onClick={logout} className="text-left text-red-600">Keluar</button></> : <><Link to="/login">Masuk</Link><Link to="/register">Daftar Akun</Link></>}</div>}
    </header>
    <main><Outlet/></main>
    <footer className="footer"><div className="container-page grid md:grid-cols-3 gap-8"><div><div className="brand text-white"><span className="brand-mark"><CarFront size={22}/></span><span>ridecare<small>DRIVE WITH CARE</small></span></div><p className="text-slate-400 text-sm mt-4 max-w-xs">Perjalanan lebih mudah dimulai dari kendaraan yang tepat. Temukan mobil pilihanmu bersama Ride Care.</p></div><div><h4 className="footer-title">Navigasi</h4><div className="grid grid-cols-2 gap-3 text-sm text-slate-400"><Link to="/cars">Katalog Mobil</Link><Link to="/my-bookings">Penyewaan</Link><Link to="/transactions">Transaksi</Link><Link to="/chat">Hubungi Admin</Link></div></div><div><h4 className="footer-title">Layanan Pelanggan</h4><p className="text-sm text-slate-400">Butuh bantuan pemesanan? Tim Ride Care siap membantu melalui fitur chat.</p><Link to="/chat" className="inline-flex items-center gap-2 text-emerald-300 mt-3 text-sm font-semibold"><MessageCircle size={16}/> Chat Admin</Link></div></div><div className="container-page border-t border-white/10 mt-10 pt-5 text-xs text-slate-500">© 2026 Ride Care. Frontend prototype.</div></footer>
  </div>;
}
