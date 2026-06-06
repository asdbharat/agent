<?php

final class LeadScoringService
{
    public static function score(array $customer): array
    {
        $score = 0;
        $reasons = [];

        if (!empty($customer['down_payment_ready'])) {
            $score += 20;
            $reasons[] = 'Budget ready';
        }
        if (($customer['loan_approval_status'] ?? '') === 'Approved') {
            $score += 15;
            $reasons[] = 'Loan approved';
        }
        if (!empty($customer['site_visit_count'])) {
            $score += 20;
            $reasons[] = 'Site visit completed';
        }
        if (!empty($customer['family_involved'])) {
            $score += 10;
            $reasons[] = 'Family involved';
        }
        if (($customer['status'] ?? '') === 'Negotiation') {
            $score += 20;
            $reasons[] = 'Negotiation started';
        }
        if (!empty($customer['document_count'])) {
            $score += 15;
            $reasons[] = 'Documents submitted';
        }

        $score = min($score, 100);
        $label = $score >= 90 ? 'Hot Lead' : ($score >= 70 ? 'Warm Lead' : 'Cold Lead');
        $priority = $score >= 90 ? 'High' : ($score >= 70 ? 'Medium' : 'Low');

        return compact('score', 'label', 'priority', 'reasons');
    }
}
