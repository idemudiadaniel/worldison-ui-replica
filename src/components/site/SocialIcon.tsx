import { Facebook, Instagram, Linkedin, MapPin, MessageCircle, Music2, Twitter, Youtube } from "lucide-react";

export function SocialIcon({ name, className }: { name: string; className?: string }) {
  const props = className ? { className } : {};
  switch (name) {
    case "LinkedIn": return <Linkedin {...props} />;
    case "Facebook": return <Facebook {...props} />;
    case "X (Twitter)": return <Twitter {...props} />;
    case "Instagram": return <Instagram {...props} />;
    case "YouTube": return <Youtube {...props} />;
    case "TikTok": return <Music2 {...props} />;
    case "WhatsApp": return <MessageCircle {...props} />;
    default: return <MapPin {...props} />;
  }
}
