import { createFileRoute } from "@tanstack/react-router";
import { ClipboardList, LayoutDashboard } from "lucide-react";
import { PortalShell, parseTab } from "@/components/portal/PortalShell";
import { AdminOverview, AdminRequests } from "@/components/portal/admin";
import { pageHead } from "@/lib/site";

// UI preview of the Staff portal (the original sits behind sign-in); mock data only.
export const Route = createFileRoute("/staff")({
  validateSearch: parseTab,
  head: () => pageHead("Staff Portal — Worldison", "Staff dashboard"),
  component: Page,
});

const TABS = [
  { id: "overview", label: "Dashboard", icon: LayoutDashboard },
  { id: "requests", label: "Service Requests", icon: ClipboardList },
  
];

function Page() {
  const { tab } = Route.useSearch();
  const navigate = Route.useNavigate();
  return (
    <PortalShell portal="Staff Portal" user={{ name: "Joy Asemota", role: "Staff" }} tabs={TABS} tab={tab} onTab={(t) => navigate({ search: { tab: t } })}>
      {tab === "requests" ? <AdminRequests /> : <AdminOverview />}
    </PortalShell>
  );
}
