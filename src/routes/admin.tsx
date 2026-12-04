import { createFileRoute } from "@tanstack/react-router";
import { BookOpen, ClipboardList, LayoutDashboard, Users } from "lucide-react";
import { PortalShell, parseTab } from "@/components/portal/PortalShell";
import { AdminCourses, AdminOverview, AdminRequests, AdminUsers } from "@/components/portal/admin";
import { pageHead } from "@/lib/site";

// UI preview of the Admin portal (the original sits behind sign-in); mock data only.
export const Route = createFileRoute("/admin")({
  validateSearch: parseTab,
  head: () => pageHead("Admin Portal — Worldison", "Admin dashboard"),
  component: Page,
});

const TABS = [
  { id: "overview", label: "Dashboard", icon: LayoutDashboard },
  { id: "requests", label: "Service Requests", icon: ClipboardList },
  { id: "users", label: "Users", icon: Users },
  { id: "courses", label: "Courses", icon: BookOpen },
];

function Page() {
  const { tab } = Route.useSearch();
  const navigate = Route.useNavigate();
  return (
    <PortalShell portal="Admin Portal" user={{ name: "Admin Account", role: "Admin" }} tabs={TABS} tab={tab} onTab={(t) => navigate({ search: { tab: t } })}>
      {tab === "requests" ? <AdminRequests /> : tab === "users" ? <AdminUsers /> : tab === "courses" ? <AdminCourses /> : <AdminOverview />}
    </PortalShell>
  );
}
