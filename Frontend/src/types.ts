export type CarStatus = "Available" | "Booked" | "Rented" | "Sold Out" | "Maintenance";
export type BookingStatus = "Pending" | "Confirmed" | "Ongoing" | "Completed" | "Cancelled";
export type PaymentStatus = "Unpaid" | "Pending Verification" | "Paid" | "Rejected" | "Refunded";
export type RentalType = "hour" | "day";

export interface Car {
  id: number;
  name: string;
  brand: string;
  category: string;
  year: number;
  seats: number;
  transmission: string;
  fuel: string;
  priceHour: number;
  priceDay: number;
  status: CarStatus;
  image: string;
  description: string;
}

export interface Booking {
  id: string;
  carId: number;
  carName: string;
  customer: string;
  customerEmail?: string;
  phone: string;
  start: string;
  end: string;
  rentalType: RentalType;
  duration: number;
  total: number;
  paymentMethod: string;
  paymentStatus: PaymentStatus;
  status: BookingStatus;
  createdAt: string;
}

export interface Message {
  id: number;
  from: "customer" | "admin";
  text: string;
  time: string;
  customerEmail: string;
}
