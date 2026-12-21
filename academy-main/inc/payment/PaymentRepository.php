<?php

/**
 * Worldison Academy
 * Payment Repository
 *
 * Handles payment-related database queries.
 *
 * This class does NOT:
 *
 * - Process Paystack transactions
 * - Verify Paystack payments
 * - Create enrollments
 * - Send emails
 * - Render HTML
 *
 * It only retrieves payment data from the database.
 */

class PaymentRepository
{
    private PDO $pdo;


    /**
     * PaymentRepository constructor.
     */
    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }


    /**
     * Get all payments.
     *
     * Used by:
     *
     * - Admin
     * - CEO
     *
     * This returns payments from all users.
     *
     * @return array
     */
    public function getAllPayments(): array
    {
        $stmt = $this->pdo->query("
            SELECT
                p.id,
                p.user_id,
                p.course_id,
                p.amount,
                p.reference,
                p.method,
                p.status,
                NULL AS paid_at,
                p.created_at,

                u.name AS user_name,
                u.email AS user_email,

                c.title AS course_title

            FROM payments p

            INNER JOIN users u
                ON u.id = p.user_id

            INNER JOIN courses c
                ON c.id = p.course_id

            ORDER BY p.created_at DESC
        ");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    /**
     * Get payments belonging to a specific user.
     *
     * This is used by the user's personal
     * payment history page.
     *
     * IMPORTANT:
     *
     * The user ID comes from the authenticated session.
     *
     * @param int $userId
     *
     * @return array
     */
    public function getUserPayments(int $userId): array
    {
        if ($userId <= 0) {
            return [];
        }

        $stmt = $this->pdo->prepare("
            SELECT
                p.id,
                p.course_id,
                p.amount,
                p.reference,
                p.method,
                p.status,
                NULL AS paid_at,
                p.created_at,

                c.title AS course_title

            FROM payments p

            INNER JOIN courses c
                ON c.id = p.course_id

            WHERE p.user_id = ?

            ORDER BY p.created_at DESC
        ");

        $stmt->execute([
            $userId
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    /**
     * Find a payment by reference.
     *
     * Used by payment processing.
     *
     * @param string $reference
     *
     * @return array|null
     */
    public function findByReference(
        string $reference
    ): ?array {

        $reference = trim($reference);

        if ($reference === '') {
            return null;
        }

        $stmt = $this->pdo->prepare("
            SELECT *
            FROM payments
            WHERE reference = ?
            LIMIT 1
        ");

        $stmt->execute([
            $reference
        ]);

        $payment = $stmt->fetch(PDO::FETCH_ASSOC);

        return $payment ?: null;
    }
        /**
     * Get complete payment details by payment ID.
     *
     * Used by administrators.
     *
     * @param int $paymentId
     *
     * @return array|null
     */
    public function getPaymentDetails(int $paymentId): ?array
    {
        if ($paymentId <= 0) {
            return null;
        }

        $stmt = $this->pdo->prepare("
            SELECT
                p.*,

                u.name AS user_name,
                u.email AS user_email,

                c.title AS course_title

            FROM payments p

            INNER JOIN users u
                ON u.id = p.user_id

            INNER JOIN courses c
                ON c.id = p.course_id

            WHERE p.id = ?

            LIMIT 1
        ");

        $stmt->execute([
            $paymentId
        ]);

        $payment = $stmt->fetch(PDO::FETCH_ASSOC);

        return $payment ?: null;
    }


    /**
     * Get payment details belonging to a specific user.
     *
     * This is important for the user's own payment-details page.
     *
     * The payment ID AND user ID must match.
     *
     * @param int $paymentId
     * @param int $userId
     *
     * @return array|null
     */
    public function getUserPaymentDetails(
        int $paymentId,
        int $userId
    ): ?array {

        if (
            $paymentId <= 0 ||
            $userId <= 0
        ) {
            return null;
        }

        $stmt = $this->pdo->prepare("
            SELECT
                p.*,

                c.title AS course_title

            FROM payments p

            INNER JOIN courses c
                ON c.id = p.course_id

            WHERE p.id = ?
              AND p.user_id = ?

            LIMIT 1
        ");

        $stmt->execute([
            $paymentId,
            $userId
        ]);

        $payment = $stmt->fetch(PDO::FETCH_ASSOC);

        return $payment ?: null;
    }
}
