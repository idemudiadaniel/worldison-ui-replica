export type PortalStatus = "draft" | "pending" | "approved" | "rejected" | "active" | "archived" | "paid" | "failed" | "cancelled";

export type Paginated<T> = {
  items: T[];
  page: number;
  pageSize: number;
  total: number;
};

export type ApiEnvelope<T> = {
  data: T;
  meta?: { page?: number; pageSize?: number; total?: number };
};

export type CourseSummary = {
  id: number;
  title: string;
  slug: string;
  category: string;
  status: "draft" | "published" | "archived";
  type: "free" | "paid";
  price: number;
};

export type Enrollment = {
  id: number;
  studentId: number;
  studentName: string;
  courseId: number;
  courseTitle: string;
  status: "active" | "cancelled";
  progress: number;
  enrolledAt: string;
};

export type Lesson = {
  id: number;
  courseId: number;
  moduleTitle: string;
  title: string;
  type: "text" | "video" | "mixed";
  status: "draft" | "published";
  order: number;
  durationMinutes: number;
};

export type Assessment = {
  id: number;
  lessonId: number;
  title: string;
  questionCount: number;
  passMark: number;
};

export type Payment = {
  id: number;
  reference: string;
  studentName: string;
  courseTitle: string;
  amount: number;
  method: "paystack" | "manual";
  status: "pending" | "success" | "failed";
  createdAt: string;
};

export type Certificate = {
  id: number;
  code: string;
  studentName: string;
  courseTitle: string;
  status: "pending" | "approved" | "rejected";
  issuedAt?: string;
};

export type UserAccount = {
  id: number;
  name: string;
  email: string;
  role: "student" | "instructor" | "admin" | "ceo";
  status: "pending" | "approved" | "rejected";
};

export type EarningsSummary = {
  available: number;
  pending: number;
  paid: number;
};
