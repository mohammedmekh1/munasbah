<?php
/**
 * Statistics class.
 *
 * @package Invitation_Manager_Pro
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

class IMPRO_Statistics {

    private $database;
    private $guest_manager;
    private $event_manager;
    private $invitation_manager;
    private $rsvp_manager;

    public function __construct() {
        $this->database = new IMPRO_Database();
        $this->guest_manager = new IMPRO_Guest_Manager();
        $this->event_manager = new IMPRO_Event_Manager();
        $this->invitation_manager = new IMPRO_Invitation_Manager();
        $this->rsvp_manager = new IMPRO_RSVP_Manager();
    }

    /**
     * Get overall statistics for the plugin.
     *
     * @return array Comprehensive statistics.
     */
    public function get_overall_statistics() {
        $stats = [];

        // Event statistics
        $event_stats = $this->event_manager->get_event_statistics();
        $stats['events'] = [
            'total' => $event_stats['total'],
            'upcoming' => $event_stats['upcoming'],
            'past' => $event_stats['past'],
        ];

        // Guest statistics
        $guest_stats = $this->guest_manager->get_guest_statistics();
        $stats['guests'] = [
            'total' => $guest_stats['total'],
            'plus_one_allowed' => $guest_stats['plus_one_allowed'],
            'categories' => $guest_stats['categories'],
            'gender_distribution' => $guest_stats['gender_distribution'],
            'age_range_distribution' => $guest_stats['age_range_distribution'],
            'relationship_distribution' => $guest_stats['relationship_distribution'],
        ];

        // Invitation statistics
        $invitation_stats = $this->invitation_manager->get_invitation_statistics();
        $stats['invitations'] = [
            'total' => $invitation_stats['total'],
            'sent' => $invitation_stats['sent'],
            'opened' => $invitation_stats['opened'],
            'pending' => $invitation_stats['pending'],
            'not_opened' => $invitation_stats['not_opened'],
        ];

        // RSVP statistics
        $rsvp_stats = $this->rsvp_manager->get_rsvp_statistics();
        $stats['rsvps'] = [
            'total' => $rsvp_stats['total'],
            'accepted' => $rsvp_stats['accepted'],
            'declined' => $rsvp_stats['declined'],
            'pending' => $rsvp_stats['pending'],
            'plus_one_count' => $rsvp_stats['plus_one_count'],
            'total_attending' => $rsvp_stats['total_attending'],
        ];

        return $stats;
    }
}


