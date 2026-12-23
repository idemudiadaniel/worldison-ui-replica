import { useState } from "react";
import { createFileRoute, Navigate } from "@tanstack/react-router";
import { BookOpen, DollarSign, LayoutDashboard, Settings, Users, ClipboardCheck, Layers3 } from "lucide-react";
import { PortalShell, type PortalTab } from "@/components/portal/PortalShell";
import { InstructorCourses, InstructorGrading, InstructorOverview, InstructorStudents } from "@/components/portal/instructor";
import { InstructorCourseEditor, InstructorCurriculumBuilder, InstructorEarnings } from "@/components/portal/PortalFeatures";
import { pageHead } from "@/lib/site";
import { hasRole, useAuth } from "@/lib/portal/auth-context";

const tabs: PortalTab[] = [
  { id: "overview", label: "Dashboard", icon: LayoutDashboard },
  { id: "courses", label: "My courses", icon: BookOpen },
  { id: "editor", label: "Course editor", icon: Settings },
  { id: "curriculum", label: "Curriculum", icon: Layers3 },
  { id: "students", label: "Students", icon: Users },
  { id: "grading", label: "Assessments", icon: ClipboardCheck },
  { id: "earnings", label: "Earnings", icon: DollarSign },
];

function InstructorPortal() {
  const { user, loading } = useAuth();
  const [tab, setTab] = useState("overview");
  if (loading) return <div className="flex min-h-screen items-center justify-center"><p className="text-sm text-muted-foreground">Checking your session…</p></div>;
  if (!user) return <Navigate to="/login" replace />;
  if (!hasRole(user, "instructor") && !hasRole(user, "admin")) return <Navigate to="/student" replace />;
  const [selectedCourseId, setSelectedCourseId] = useState<number | null>(null);
  const content = tab === "courses" ? <InstructorCourses onCreate={() => { setSelectedCourseId(null); setTab("editor"); }} onEdit={(id) => { setSelectedCourseId(id); setTab("editor"); }} />
    : tab === "editor" ? <InstructorCourseEditor courseId={selectedCourseId} onSaved={() => setTab("courses")} />
    : tab === "curriculum" ? <InstructorCurriculumBuilder />
    : tab === "students" ? <InstructorStudents />
    : tab === "grading" ? <InstructorGrading />
    : tab === "earnings" ? <InstructorEarnings />
    : <InstructorOverview />;
  return <PortalShell portal="Instructor portal" user={{ name: user.name, role: "Instructor" }} tabs={tabs} tab={tab} onTab={setTab}>{content}</PortalShell>;
}

export const Route = createFileRoute("/instructor")({
  head: () => pageHead("Instructor Portal — Worldison", "Manage courses and students in the Worldison Academy instructor workspace."),
  component: InstructorPortal,
});
