import type { ApiEnvelope, CourseSummary, EarningsSummary, Enrollment, Paginated, Payment, Certificate, UserAccount } from "./types";

const delay = (ms = 120) => new Promise((resolve) => setTimeout(resolve, ms));

async function mockResponse<T>(data: T): Promise<ApiEnvelope<T>> {
  await delay();
  return { data };
}

export const portalMockService = {
  async courses(): Promise<ApiEnvelope<Paginated<CourseSummary>>> {
    return mockResponse({
      items: [
        { id: 1, title: "HSE Level 3", slug: "hse-level-3", category: "HSE", status: "published", type: "paid", price: 185000 },
        { id: 2, title: "Fire Safety & Prevention", slug: "fire-safety", category: "Fire Safety", status: "published", type: "paid", price: 95000 },
        { id: 3, title: "First Aid at Work", slug: "first-aid", category: "First Aid", status: "draft", type: "free", price: 0 },
      ],
      page: 1,
      pageSize: 20,
      total: 3,
    });
  },

  async enrollments(): Promise<ApiEnvelope<Paginated<Enrollment>>> {
    return mockResponse({
      items: [
        { id: 1, studentId: 12, studentName: "Osaze Ehigie", courseId: 1, courseTitle: "HSE Level 3", status: "active", progress: 68, enrolledAt: "2026-01-10" },
        { id: 2, studentId: 13, studentName: "Blessing Okoro", courseId: 1, courseTitle: "HSE Level 3", status: "active", progress: 82, enrolledAt: "2026-02-14" },
        { id: 3, studentId: 14, studentName: "Ifeanyi Nwosu", courseId: 2, courseTitle: "Fire Safety & Prevention", status: "active", progress: 45, enrolledAt: "2026-03-02" },
      ],
      page: 1,
      pageSize: 20,
      total: 3,
    });
  },

  async payments(): Promise<ApiEnvelope<Paginated<Payment>>> {
    return mockResponse({
      items: [
        { id: 1, reference: "PAY-2026-0142", studentName: "Osaze Ehigie", courseTitle: "HSE Level 3", amount: 185000, method: "paystack", status: "success", createdAt: "2026-01-10" },
        { id: 2, reference: "PAY-2026-0188", studentName: "Blessing Okoro", courseTitle: "HSE Level 3", amount: 185000, method: "manual", status: "pending", createdAt: "2026-03-20" },
      ],
      page: 1,
      pageSize: 20,
      total: 2,
    });
  },

  async certificates(): Promise<ApiEnvelope<Paginated<Certificate>>> {
    return mockResponse({
      items: [
        { id: 1, code: "WSC-FS-2026-0381", studentName: "Grace Idahosa", courseTitle: "Fire Safety & Prevention", status: "approved", issuedAt: "2026-10-14" },
        { id: 2, code: "WSC-H1-2026-0127", studentName: "Osaze Ehigie", courseTitle: "HSE Level 1", status: "pending" },
      ],
      page: 1,
      pageSize: 20,
      total: 2,
    });
  },

  async users(): Promise<ApiEnvelope<Paginated<UserAccount>>> {
    return mockResponse({
      items: [
        { id: 12, name: "Osaze Ehigie", email: "osaze.e@example.com", role: "student", status: "approved" },
        { id: 13, name: "Engr. David Omoruyi", email: "d.omoruyi@example.com", role: "instructor", status: "approved" },
        { id: 14, name: "Admin Account", email: "admin@example.com", role: "admin", status: "approved" },
      ],
      page: 1,
      pageSize: 20,
      total: 3,
    });
  },

  async earnings(): Promise<ApiEnvelope<EarningsSummary>> {
    return mockResponse({ available: 1240000, pending: 390000, paid: 2800000 });
  },
};
