import { createFileRoute } from "@tanstack/react-router";
import { BookOpen, ClipboardCheck, LayoutDashboard, Users } from "lucide-react";
import { PortalShell, parseTab } from "@/components/portal/PortalShell";
import { InstructorCourses, InstructorGrading, InstructorOverview, InstructorStudents } from "@/components/portal/instructor";
import { pageHead } from "@/lib/site";

// UI preview of the instructor portal (the original sits behind sign-in); mock data only.
export const Route = createFileRoute("/instructor")({
  validateSearch: parseTab,
  head: () => pageHead("Instructor Portal — Worldison", "Instructor dashboard"),
  component: InstructorPage,
});

const TABS = [
  { id: "overview", label: "Dashboard", icon: LayoutDashboard },
  { id: "courses", label: "My Courses", icon: BookOpen },
  { id: "students", label: "Students", icon: Users },
  { id: "grading", label: "Grading", icon: ClipboardCheck },
];

function InstructorPage() {
  const { tab } = Route.useSearch();
  const navigate = Route.useNavigate();
  return (
    <PortalShell portal="Instructor Portal" user={{ name: "Engr. David Omoruyi", role: "Instructor" }} tabs={TABS} tab={tab} onTab={(t) => navigate({ search: { tab: t } })}>
      {tab === "courses" ? <InstructorCourses /> : tab === "students" ? <InstructorStudents /> : tab === "grading" ? <InstructorGrading /> : <InstructorOverview />}
    </PortalShell>
  );
}
