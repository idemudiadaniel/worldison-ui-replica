import {
  ShieldCheck, Leaf, Sparkles, Bug, Lock, GraduationCap, HardHat, ClipboardCheck, Flame,
  Fuel, Factory, Building2, Truck, Plane, HeartPulse, Hotel, Building, ShoppingBag, Warehouse,
  Landmark, HandHeart, Home, Wheat, type LucideIcon,
} from "lucide-react";

export const serviceIcons: Record<string, LucideIcon> = {
  "hse-safety": ShieldCheck, " Fire Systems": ShieldCheck, environmental: Leaf, cleaning: Sparkles,
  fumigation: Bug, security: Lock, training: GraduationCap, "equipment-ppe": HardHat, consultancy: ClipboardCheck,
};
export const industryIcons: Record<string, LucideIcon> = {
  "oil-and-gas": Fuel, manufacturing: Factory, construction: Building2, logistics: Truck, aviation: Plane,
  healthcare: HeartPulse, hospitality: Hotel, hotels: Building, retail: ShoppingBag, warehousing: Warehouse,
  education: GraduationCap, government: Landmark, ngos: HandHeart, "residential-and-estates": Home, agriculture: Wheat,
};
export const FireIcon = Flame;
