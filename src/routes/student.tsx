import { createFileRoute } from "@tanstack/react-router";
import { Award, BookOpen, ClipboardCheck, LayoutDashboard, PlayCircle } from "lucide-react";
import { PortalShell, parseTab } from "@/components/portal/PortalShell";
import { StudentCertificates, StudentCourses, StudentExam, StudentLesson, StudentOverview } from "@/components/portal/student";
import { student } from "@/lib/portal-mock";
import { pageHead } from "@/lib/site";

// UI preview of the student portal (the original sits behind sign-in); mock data only.
export const Route = createFileRoute("/student")({
  validateSearch: parseTab,
  head: () => pageHead("Student Portal — Worldison", "Student dashboard"),
  component: StudentPage,
});

const TABS = [
  { id: "overview", label: "Dashboard", icon: LayoutDashboard },
  { id: "courses", label: "My Courses", icon: BookOpen },
  { id: "lesson", label: "Lesson Player", icon: PlayCircle },
  { id: "exam", label: "Assessments", icon: ClipboardCheck },
  { id: "certificates", label: "Certificates", icon: Award },
];

function StudentPage() {
  const { tab } = Route.useSearch();
  const navigate = Route.useNavigate();
  const go = (t: string) => navigate({ search: { tab: t } });
  return (
    <PortalShell portal="Student Portal" user={{ name: student.name, role: "Student" }} tabs={TABS} tab={tab} onTab={go}>
      {tab === "courses" ? <StudentCourses go={go} /> : tab === "lesson" ? <StudentLesson /> : tab === "exam" ? <StudentExam /> : tab === "certificates" ? <StudentCertificates /> : <StudentOverview go={go} />}
    </PortalShell>
  );
}
