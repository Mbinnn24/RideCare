import { Navigate, Route, Routes } from "react-router-dom";
import type { ReactElement } from "react";
import { AppProvider } from "./context/AppContext";
import CustomerLayout from "./layouts/CustomerLayout";
import AdminLayout from "./layouts/AdminLayout";
import {
  HomePage, CarsPage, CarDetailPage, CheckoutPage, LoginPage, RegisterPage,
  CustomerDashboardPage, MyBookingsPage, TransactionsPage, RefundPage, ChatPage, ProfilePage
} from "./pages/CustomerPages";
import {
  AdminLoginPage, AdminDashboardPage, AdminCarsPage, AdminBookingsPage, AdminPaymentsPage,
  AdminTransactionsPage, AdminRefundsPage, AdminChatPage, AdminTrackingPage
} from "./pages/AdminPages";

function AdminGuard() {
  const isAdmin = localStorage.getItem("rc_user_role") === "admin";
  return isAdmin ? <AdminLayout/> : <Navigate to="/admin/login" replace/>;
}
function CustomerGuard({ children }: { children: ReactElement }) {
  const isCustomer = localStorage.getItem("rc_user_role") === "customer";
  return isCustomer ? children : <Navigate to="/login" replace/>;
}

export default function App() {
  return <AppProvider><Routes>
    <Route element={<CustomerLayout/>}>
      <Route path="/" element={<HomePage/>}/>
      <Route path="/cars" element={<CarsPage/>}/>
      <Route path="/cars/:id" element={<CarDetailPage/>}/>
      <Route path="/checkout/:id" element={<CustomerGuard><CheckoutPage/></CustomerGuard>}/>
      <Route path="/login" element={<LoginPage/>}/>
      <Route path="/register" element={<RegisterPage/>}/>
      <Route path="/customer" element={<CustomerGuard><CustomerDashboardPage/></CustomerGuard>}/>
      <Route path="/my-bookings" element={<CustomerGuard><MyBookingsPage/></CustomerGuard>}/>
      <Route path="/transactions" element={<CustomerGuard><TransactionsPage/></CustomerGuard>}/>
      <Route path="/refund" element={<CustomerGuard><RefundPage/></CustomerGuard>}/>
      <Route path="/chat" element={<CustomerGuard><ChatPage/></CustomerGuard>}/>
      <Route path="/profile" element={<CustomerGuard><ProfilePage/></CustomerGuard>}/>
    </Route>
    <Route path="/admin/login" element={<AdminLoginPage/>}/>
    <Route path="/admin" element={<AdminGuard/>}>
      <Route index element={<AdminDashboardPage/>}/>
      <Route path="cars" element={<AdminCarsPage/>}/>
      <Route path="bookings" element={<AdminBookingsPage/>}/>
      <Route path="payments" element={<AdminPaymentsPage/>}/>
      <Route path="transactions" element={<AdminTransactionsPage/>}/>
      <Route path="refunds" element={<AdminRefundsPage/>}/>
      <Route path="chat" element={<AdminChatPage/>}/>
      <Route path="tracking" element={<AdminTrackingPage/>}/>
    </Route>
    <Route path="*" element={<Navigate to="/" replace/>}/>
  </Routes></AppProvider>;
}
