import { NavLink, Outlet, Link, useNavigate } from "react-router-dom";
import { CarFront, LayoutDashboard, Car, CalendarCheck, CreditCard, ReceiptText, RefreshCcw, MessageCircle, MapPinned, Menu, LogOut } from "lucide-react";
import { useState } from "react";

const items = [
  ["/admin", "Dashboard", LayoutDashboard],
  ["/admin/cars", "Manajemen Mobil", Car],
  ["/admin/bookings", "Booking", CalendarCheck],
  ["/admin/payments", "Verifikasi Pembayaran", CreditCard],
  ["/admin/transactions", "Transaksi", ReceiptText],
  ["/admin/refunds", "Refund", RefreshCcw],
  ["/admin/chat", "Chat Pelanggan", MessageCircle],
  ["/admin/tracking", "Fleet Tracking", MapPinned],
] as const;

export default function AdminLayout() {
  const [mobileOpen, setMobileOpen] = useState(false);
  const navigate = useNavigate();
  const logout = () => {
    localStorage.removeItem("rc_user_role");
    localStorage.removeItem("rc_user_email");
    navigate("/admin/login");
  };
  return <div className="admin-shell">
    <aside className={`admin-sidebar ${mobileOpen ? "sidebar-open" : ""}`}>
      <Link to="/admin" className="brand text-white mb-10"><span className="brand-mark"><CarFront size={22}/></span><span>ridecare<small>ADMIN PANEL</small></span></Link>
      <p className="sidebar-label">WORKSPACE</p>
      <nav className="space-y-1">{items.map(([to,label,Icon]) => <NavLink key={to} to={to} end={to === "/admin"} onClick={() => setMobileOpen(false)} className={({isActive}) => `sidebar-link ${isActive ? "selected" : ""}`}><Icon size={18}/>{label}</NavLink>)}</nav>
      <div className="sidebar-bottom"><div className="admin-user"><div className="avatar">A</div><div><p className="text-sm font-semibold text-white">Administrator</p><p className="text-xs text-slate-400">Admin Ride Care</p></div></div><button type="button" onClick={logout} className="sidebar-link mt-3 w-full text-left"><LogOut size={17}/>Keluar dari Admin</button></div>
    </aside>
    <div className="admin-main"><header className="admin-topbar"><button className="icon-button md:hidden" onClick={() => setMobileOpen(!mobileOpen)}><Menu/></button><div><p className="text-sm font-bold text-ink">Admin Management</p><p className="text-xs muted">Kelola operasional Ride Care</p></div><div className="ml-auto flex items-center gap-3"><span className="hidden sm:block text-xs text-slate-500">Administrator</span><div className="avatar">A</div></div></header><div className="admin-content"><Outlet/></div></div>
  </div>;
}
