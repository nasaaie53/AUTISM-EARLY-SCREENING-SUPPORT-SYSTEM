<?php

namespace App\Services;

class MChatScoringService
{
    /**
     * Official 20-item M-CHAT-R questionnaire.
     * Reverse-scored items (where 'yes' adds 1 risk point): Q2, Q5, Q12.
     * Standard items (where 'no' adds 1 risk point): all other 17 items.
     */
    public function getQuestions(): array
    {
        return [
            1 => [
                'text' => 'If you point at something across the room, does your child look at it? (For example, if you point at a toy or an animal, does your child look at the toy or animal?)',
                'domain' => 'Joint Attention',
                'risk_answer' => 'no',
            ],
            2 => [
                'text' => 'Have you ever wondered if your child might be deaf?',
                'domain' => 'Sensory & Auditory Response',
                'risk_answer' => 'yes',
            ],
            3 => [
                'text' => 'Does your child play pretend or make-believe? (For example, pretend to drink from an empty cup, pretend to talk on a phone, or pretend to feed a doll or stuffed animal?)',
                'domain' => 'Imaginative Play',
                'risk_answer' => 'no',
            ],
            4 => [
                'text' => 'Does your child like climbing on things? (For example, furniture, playground equipment, or stairs)',
                'domain' => 'Motor & Exploration',
                'risk_answer' => 'no',
            ],
            5 => [
                'text' => 'Does your child make unusual finger movements near his or her eyes? (For example, does your child wiggle his or her fingers close to his or her eyes?)',
                'domain' => 'Repetitive / Sensory Behavior',
                'risk_answer' => 'yes',
            ],
            6 => [
                'text' => 'Does your child point with one finger to ask for something or to get help? (For example, pointing to a snack or toy that is out of reach)',
                'domain' => 'Communication',
                'risk_answer' => 'no',
            ],
            7 => [
                'text' => 'Does your child point with one finger to show you something interesting? (For example, pointing to an airplane in the sky or a big truck in the road)',
                'domain' => 'Joint Attention',
                'risk_answer' => 'no',
            ],
            8 => [
                'text' => 'Is your child interested in other children? (For example, does your child watch other children, smile at them, or go to them?)',
                'domain' => 'Social Interaction',
                'risk_answer' => 'no',
            ],
            9 => [
                'text' => 'Does your child show you things by bringing them to you or holding them up for you to see — not to get help, but just to share?',
                'domain' => 'Joint Attention',
                'risk_answer' => 'no',
            ],
            10 => [
                'text' => 'Does your child respond when you call his or her name? (For example, does he or she look up, talk or babble, or stop what he or she is doing when you call his or her name?)',
                'domain' => 'Social & Name Response',
                'risk_answer' => 'no',
            ],
            11 => [
                'text' => 'When you smile at your child, does he or she smile back at you?',
                'domain' => 'Social Reciprocity',
                'risk_answer' => 'no',
            ],
            12 => [
                'text' => 'Does your child get upset by everyday noises? (For example, does your child scream or cry to noise such as a vacuum cleaner or loud music?)',
                'domain' => 'Sensory & Auditory Response',
                'risk_answer' => 'yes',
            ],
            13 => [
                'text' => 'Does your child walk?',
                'domain' => 'Motor Milestone',
                'risk_answer' => 'no',
            ],
            14 => [
                'text' => 'Does your child look you in the eye when you are talking to him or her, playing with him or her, or dressing him or her?',
                'domain' => 'Eye Contact & Social',
                'risk_answer' => 'no',
            ],
            15 => [
                'text' => 'Does your child try to copy what you do? (For example, wave bye-bye, clap, or make a funny noise when you do)',
                'domain' => 'Imitation',
                'risk_answer' => 'no',
            ],
            16 => [
                'text' => 'If you turn your head to look at something, does your child look around to see what you are looking at?',
                'domain' => 'Joint Attention',
                'risk_answer' => 'no',
            ],
            17 => [
                'text' => 'Does your child try to get you to watch him or her? (For example, does your child look at you for praise, or say "look" or "watch me"?)',
                'domain' => 'Social Reciprocity',
                'risk_answer' => 'no',
            ],
            18 => [
                'text' => 'Does your child understand when you tell him or her to do something? (For example, if you don’t point, can your child understand "put the book on the chair" or "bring me the blanket"?)',
                'domain' => 'Receptive Communication',
                'risk_answer' => 'no',
            ],
            19 => [
                'text' => 'If something new happens, does your child look at your face to see how you feel about it? (For example, if he or she hears a strange or funny noise, or sees a new toy, will he or she look at your face?)',
                'domain' => 'Social Referencing',
                'risk_answer' => 'no',
            ],
            20 => [
                'text' => 'Does your child like movement activities? (For example, being swung or bounced on your knee)',
                'domain' => 'Motor & Sensory',
                'risk_answer' => 'no',
            ],
        ];
    }

    public function evaluate(array $submittedAnswers): array
    {
        $questions = $this->getQuestions();
        $score = 0;
        $answerRows = [];

        foreach ($questions as $number => $meta) {
            $answer = strtolower((string) ($submittedAnswers[$number] ?? 'no'));
            $isRisk = $answer === $meta['risk_answer'];

            if ($isRisk) {
                $score++;
            }

            $answerRows[] = [
                'question_number' => $number,
                'answer' => $answer,
                'risk_response' => $isRisk,
            ];
        }

        $riskLevel = match (true) {
            $score >= 8 => 'High Risk',
            $score >= 3 => 'Medium Risk',
            default => 'Low Risk',
        };

        return [
            'total_score' => $score,
            'risk_level' => $riskLevel,
            'answer_rows' => $answerRows,
        ];
    }
}
