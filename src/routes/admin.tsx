import { useState } from "react";
import { createFileRoute, Navigate } from "@tanstack/react-router";
import { Award, BarChart3, BookOpen, CreditCard, LayoutDashboard, ReceiptText, Settings, Users, FolderTree, ClipboardList } from "lucide-react";
import { PortalShell, type PortalTab } from "@/components/portal/PortalShell";
import { AdminCourses, AdminOverview, AdminRequests, AdminUsers } from "@/components/portal/admin";
import { AdminCategoriesAndContent, AdminCertificateManagement, AdminEnrollmentManagement, AdminPaymentManagement, AdminReportsAndLogs, InstructorCourseEditor } from "@/components/portal/PortalFeatures";
import { pageHead } from "@/lib/site";
import { hasRole, useAuth } from "@/lib/portal/auth-context";

const tabs: PortalTab[] = [
  { id: "overview", label: "Dashboard", icon: LayoutDashboard },
  { id: "users", label: "Users", icon: Users },
  { id: "courses", label: "Courses", icon: BookOpen },
  { id: "course-editor", label: "Course editor", icon: Settings },
  { id: "categories", label: "Categories & content", icon: FolderTree },
  { id: "enrollments", label: "Enrollments", icon: ClipboardList },
  { id: "payments", label: "Payments", icon: CreditCard },
  { id: "certificates", label: "Certificates", icon: Award },
  { id: "requests", label: "Service requests", icon: ReceiptText },
  { id: "reports", label: "Reports & logs", icon: BarChart3 },
  { id: "settings", label: "Settings", icon: Settings },
];

function AdminPortal() {
  const { user, loading } = useAuth();
  const [tab, setTab] = useState("overview");
  if (loading) return <div className="flex min-h-screen items-center justify-center"><p className="text-sm text-muted-foreground">Checking your session…</p></div>;
  if (!user) return <Navigate to="/login" replace />;
  if (!hasRole(user, "admin")) return <Navigate to={hasRole(user, "instructor") ? "/instructor" : "/student"} replace />;
  const [selectedCourseId, setSelectedCourseId] = useState<number | null>(null);
  const content = tab === "users" ? <AdminUsers />
    : tab === "courses" ? <AdminCourses onCreate={() => { setSelectedCourseId(null); setTab("course-editor"); }} onEdit={(id) => { setSelectedCourseId(id); setTab("course-editor"); }} />
    : tab === "course-editor" ? <InstructorCourseEditor courseId={selectedCourseId} adminMode onSaved={() => setTab("courses")} />
    : tab === "categories" ? <AdminCategoriesAndContent />
    : tab === "enrollments" ? <AdminEnrollmentManagement />
    : tab === "payments" ? <AdminPaymentManagement />
    : tab === "certificates" ? <AdminCertificateManagement />
    : tab === "requests" ? <AdminRequests />
    : tab === "reports" ? <AdminReportsAndLogs />
    : tab === "settings" ? <AdminReportsAndLogs />
    : <AdminOverview />;
  return <PortalShell portal="Admin portal" user={{ name: user.name, role: "Admin" }} tabs={tabs} tab={tab} onTab={setTab}>{content}</PortalShell>;
}

export const Route = createFileRoute("/admin")({
  head: () => pageHead("LMS Dashboard — Worldison", "Manage Worldison Academy and service operations."),
  component: AdminPortal,
});
