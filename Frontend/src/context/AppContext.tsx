import { createContext, useContext, useEffect, useMemo, useState } from "react";
import type { ReactNode, Dispatch, SetStateAction } from "react";
import { initialBookings, initialCars } from "../data";
import type { Booking, Car, Message } from "../types";

export type CustomerAccount = { name:string; email:string; phone:string; password:string };
export type RefundRequest = { id:string; bookingId:string; customerEmail:string; customer:string; reason:string; status:"Requested"|"Approved"|"Rejected"|"Processed"; createdAt:string };
type AppContextValue = {
 cars:Car[]; bookings:Booking[]; messages:Message[]; accounts:CustomerAccount[]; refunds:RefundRequest[];
 setCars:Dispatch<SetStateAction<Car[]>>; setBookings:Dispatch<SetStateAction<Booking[]>>;
 setMessages:Dispatch<SetStateAction<Message[]>>; setRefunds:Dispatch<SetStateAction<RefundRequest[]>>;
 addBooking:(booking:Booking)=>void; register:(account:CustomerAccount)=>string|null;
};
const AppContext=createContext<AppContextValue|null>(null);
function readStorage<T>(key:string,fallback:T):T { try { const v=localStorage.getItem(key); return v?JSON.parse(v) as T:fallback; } catch { return fallback; } }
export function AppProvider({children}:{children:ReactNode}) {
 const [cars,setCars]=useState<Car[]>(()=>readStorage("rc_cars",initialCars));
 const [bookings,setBookings]=useState<Booking[]>(()=>readStorage("rc_bookings",initialBookings));
 const [accounts,setAccounts]=useState<CustomerAccount[]>(()=>readStorage("rc_accounts",[]));
 const [messages,setMessages]=useState<Message[]>(()=>readStorage("rc_messages",[]));
 const [refunds,setRefunds]=useState<RefundRequest[]>(()=>readStorage("rc_refunds",[]));
 useEffect(()=>localStorage.setItem("rc_cars",JSON.stringify(cars)),[cars]);
 useEffect(()=>localStorage.setItem("rc_bookings",JSON.stringify(bookings)),[bookings]);
 useEffect(()=>localStorage.setItem("rc_accounts",JSON.stringify(accounts)),[accounts]);
 useEffect(()=>localStorage.setItem("rc_messages",JSON.stringify(messages)),[messages]);
 useEffect(()=>localStorage.setItem("rc_refunds",JSON.stringify(refunds)),[refunds]);
 const value=useMemo(()=>({cars,bookings,messages,accounts,refunds,setCars,setBookings,setMessages,setRefunds,
  addBooking:(booking:Booking)=>setBookings(p=>[booking,...p]),
  register:(account:CustomerAccount)=>{if(accounts.some(a=>a.email.toLowerCase()===account.email.toLowerCase()))return "Email sudah terdaftar.";setAccounts(p=>[...p,account]);return null;}
 }),[cars,bookings,messages,accounts,refunds]);
 return <AppContext.Provider value={value}>{children}</AppContext.Provider>;
}
export function useApp(){const c=useContext(AppContext);if(!c)throw new Error("useApp harus digunakan di dalam AppProvider");return c;}
