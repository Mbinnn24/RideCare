import type { Car, Booking } from "./types";

export const initialCars: Car[] = [
  {
    id: 1, name: "Toyota Avanza", brand: "Toyota", category: "MPV", year: 2024,
    seats: 7, transmission: "Manual", fuel: "Bensin", priceHour: 50000, priceDay: 500000,
    status: "Available", image: "https://images.unsplash.com/photo-1621007947382-bb3c3994e3fb?auto=format&fit=crop&w=1200&q=85",
    description: "MPV keluarga yang nyaman untuk perjalanan dalam kota maupun luar kota."
  },
  {
    id: 2, name: "Honda HR-V", brand: "Honda", category: "SUV", year: 2023,
    seats: 5, transmission: "Automatic", fuel: "Bensin", priceHour: 75000, priceDay: 700000,
    status: "Available", image: "https://images.unsplash.com/photo-1552519507-da3b142c6e3d?auto=format&fit=crop&w=1200&q=85",
    description: "SUV modern dengan kabin nyaman dan tampilan sporty."
  },
  {
    id: 3, name: "Mitsubishi Xpander", brand: "Mitsubishi", category: "MPV", year: 2024,
    seats: 7, transmission: "Automatic", fuel: "Bensin", priceHour: 65000, priceDay: 650000,
    status: "Rented", image: "https://images.unsplash.com/photo-1533473359331-0135ef1b58bf?auto=format&fit=crop&w=1200&q=85",
    description: "Pilihan ideal untuk keluarga dengan ruang kabin yang lega."
  },
  {
    id: 4, name: "Suzuki Ertiga", brand: "Suzuki", category: "MPV", year: 2022,
    seats: 7, transmission: "Manual", fuel: "Bensin", priceHour: 45000, priceDay: 450000,
    status: "Available", image: "https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=1200&q=85",
    description: "Mobil irit dan praktis untuk aktivitas harian."
  },
  {
    id: 5, name: "Toyota Fortuner", brand: "Toyota", category: "SUV", year: 2023,
    seats: 7, transmission: "Automatic", fuel: "Diesel", priceHour: 120000, priceDay: 1100000,
    status: "Maintenance", image: "https://images.unsplash.com/photo-1519641471654-76ce0107ad1b?auto=format&fit=crop&w=1200&q=85",
    description: "SUV tangguh untuk perjalanan jauh dan medan beragam."
  },
  {
    id: 6, name: "Honda Brio", brand: "Honda", category: "City Car", year: 2024,
    seats: 5, transmission: "Automatic", fuel: "Bensin", priceHour: 40000, priceDay: 400000,
    status: "Available", image: "https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?auto=format&fit=crop&w=1200&q=85",
    description: "City car ringkas yang cocok untuk mobilitas perkotaan."
  }
];

export const initialBookings: Booking[] = [
  {
    id: "RC-2026-001", carId: 3, carName: "Mitsubishi Xpander", customer: "Andi Saputra",
    phone: "081234567890", start: "2026-11-29T09:00", end: "2026-11-30T09:00",
    rentalType: "day", duration: 1, total: 650000, paymentMethod: "Transfer Bank",
    paymentStatus: "Pending Verification", status: "Pending", createdAt: "2026-11-28"
  },
  {
    id: "RC-2026-002", carId: 1, carName: "Toyota Avanza", customer: "Sinta Maharani",
    phone: "081298765432", start: "2026-11-30T10:00", end: "2026-11-30T16:00",
    rentalType: "hour", duration: 6, total: 300000, paymentMethod: "QRIS",
    paymentStatus: "Paid", status: "Confirmed", createdAt: "2026-11-27"
  }
];
