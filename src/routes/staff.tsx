import { useState } from "react";
import { createFileRoute } from "@tanstack/react-router";
import { LayoutDashboard, ShieldCheck, UserCog } from "lucide-react";
import { PortalShell, type PortalTab } from "@/components/portal/PortalShell";
import { StaffProposedPortal } from "@/components/portal/PortalFeatures";
import { pageHead } from "@/lib/site";

const tabs: PortalTab[] = [
  { id: "overview", label: "Workspace", icon: LayoutDashboard },
  { id: "permissions", label: "Permissions", icon: ShieldCheck },
  { id: "support", label: "Support queue", icon: UserCog },
];

function StaffPortal() {
  const [tab, setTab] = useState("overview");
  return <PortalShell portal="Staff portal — proposed" user={{ name: "Staff Preview", role: "Unassigned role" }} tabs={tabs} tab={tab} onTab={setTab}><StaffProposedPortal /></PortalShell>;
}

export const Route = createFileRoute("/staff")({
  head: () => pageHead("Staff Portal — Worldison", "Proposed scoped staff workspace; requires business approval."),
  component: StaffPortal,
});
