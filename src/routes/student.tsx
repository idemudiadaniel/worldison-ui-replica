import { useState } from "react";
import { createFileRoute, Navigate } from "@tanstack/react-router";
import { Award, BookOpen, CreditCard, LayoutDashboard, PlayCircle, Settings, ClipboardCheck } from "lucide-react";
import { PortalShell, type PortalTab } from "@/components/portal/PortalShell";
import { StudentCertificates, StudentCourses, StudentExam, StudentLesson, StudentOverview } from "@/components/portal/student";
import { StudentPayments, StudentProfile } from "@/components/portal/PortalFeatures";
import { pageHead } from "@/lib/site";
import { hasRole, useAuth } from "@/lib/portal/auth-context";

const tabs: PortalTab[] = [
  { id: "overview", label: "Dashboard", icon: LayoutDashboard },
  { id: "courses", label: "My courses", icon: BookOpen },
  { id: "lesson", label: "Lesson player", icon: PlayCircle },
  { id: "exam", label: "Assessments", icon: ClipboardCheck },
  { id: "certificates", label: "Certificates", icon: Award },
  { id: "payments", label: "Payment history", icon: CreditCard },
  { id: "profile", label: "Profile", icon: Settings },
];

function StudentPortal() {
  const { user, loading } = useAuth();
  const [tab, setTab] = useState("overview");
  if (loading) return <div className="flex min-h-screen items-center justify-center"><p className="text-sm text-muted-foreground">Checking your session…</p></div>;
  if (!user) return <Navigate to="/login" replace />;
  if (!hasRole(user, "student")) return <Navigate to={hasRole(user, "admin") ? "/admin" : hasRole(user, "instructor") ? "/instructor" : "/login"} replace />;
  const content = tab === "courses" ? <StudentCourses go={setTab} />
    : tab === "lesson" ? <StudentLesson />
    : tab === "exam" ? <StudentExam />
    : tab === "certificates" ? <StudentCertificates />
    : tab === "payments" ? <StudentPayments />
    : tab === "profile" ? <StudentProfile />
    : <StudentOverview go={setTab} />;
  return <PortalShell portal="Student portal" user={{ name: user.name, role: "Student" }} tabs={tabs} tab={tab} onTab={setTab}>{content}</PortalShell>;
}

export const Route = createFileRoute("/student")({
  head: () => pageHead("Student Portal — Worldison", "Access your Worldison Academy student workspace."),
  component: StudentPortal,
});
