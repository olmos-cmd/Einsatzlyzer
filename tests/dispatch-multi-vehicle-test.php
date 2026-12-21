<?php
/** Synthetic resource table. No incident data or WordPress installation required. */
define( 'ABSPATH', __DIR__ );
function add_action() {}
function add_filter() {}
function ffl_lang( $de, $en ) { return $de; }
function remove_accents( $s ) { return $s; }
function absint( $v ) { return abs( (int) $v ); }
function sanitize_text_field( $s ) { return trim( $s ); }
function sanitize_textarea_field( $s ) { return trim( $s ); }
function ffl_parse_list( $text ) { return array_filter( array_map( 'trim', preg_split( '/[,;\r\n]+/', $text ) ) ); }
function get_post_meta( $id, $key ) { global $meta; return $meta[ $key ] ?? ''; }
function delete_post_meta( $id, $key ) { global $meta; unset( $meta[ $key ] ); }
function update_post_meta( $id, $key, $value ) { global $meta; $meta[ $key ] = $value; }
require dirname( __DIR__ ) . '/includes/vehicles-depesche.php';
function verify_dispatch( $condition, $message ) {
    if ( ! $condition ) throw new RuntimeException( $message );
    echo "[OK] $message\n";
}
$registry = array();
foreach ( array( 1 => 'Nord', 2 => 'Nord', 3 => 'Sued', 4 => 'West' ) as $id => $station ) {
    $sign = "99-11-$id";
    $registry[ $sign ] = array( 'id' => $id, 'callsign' => $sign, 'station' => $station, 'municipality' => 'Beispiel', 'active' => true, 'title' => 'LF' );
}
$fmt = "%-30s%-12s%-12s%-12s%-12s%-12s\n";
$head = sprintf( $fmt, 'Ressourcen', 'Alarm', 'S3', 'S4', 'S1', 'S2' );
$t = '00:01:00';
$pdf = $head . sprintf( $fmt, '12-1: FF Nord', $t, '', '', '', '' )
    . sprintf( $fmt, 'FL ABC 99-11-1', $t, $t, '', '00:05:00', '00:10:00' )
    . sprintf( $fmt, 'FL ABC 99-11-2', $t, '', '00:04:00', '', '' )
    . "\f" . $head . sprintf( $fmt, 'FL ABC 99-11-3', $t, $t, '', '', '' )
    . sprintf( $fmt, 'FF Ost', $t, '', '', '', '00:09:00' )
    . sprintf( $fmt, 'FL ABC 99-12-9', $t, $t, $t, '', '' )
    . sprintf( $fmt, 'FF Landkreis Test KBM', $t, '', '', '', '' )
    . sprintf( $fmt, 'JOH ABC 99-11-4', $t, $t, $t, '', '' )
    . "Einsatzrückmeldungen\n" . sprintf( $fmt, 'FL ABC 99-11-4', $t, $t, $t, '', '' );
$rows = ffl_dispatch_resources( $pdf, $registry );
verify_dispatch( 8 === count( $rows ), 'Both pages, no mentions from notes' );
verify_dispatch( $rows[1]['status']['ALARM'] === $rows[1]['status']['S3'] && ! isset( $rows[1]['status']['S4'] ), 'Equal timestamps, empty S4' );
ffl_dispatch_save_forces( 1, $rows, 'apply', array(), array() );
verify_dispatch( '2' === $meta['_ffl_vehicle_ids'] && 'LF – Nord (99-11-2)' === $meta['_ffl_fahrzeuge'], 'Only registered S4 vehicles count' );
verify_dispatch( "Nord\nSued" === $meta['_ffl_einheiten'] && ! isset( $meta['_ffl_ausgerueckt'] ) && 'Ost' === $meta['_ffl_alarmiert'], 'One entry per station, including an alarm without a vehicle' );
verify_dispatch( str_contains( $meta['_ffl_dispatch_review'], '99-12-9' ) && str_contains( $meta['_ffl_dispatch_review'], 'KBM' ), 'Unknown and leadership retained internally' );
$before = $meta;
ffl_dispatch_save_forces( 1, $rows, 'append', array(), array() );
verify_dispatch( $before === $meta, 'Repeat import is idempotent' );
$meta['_ffl_einheiten'] .= "\nManual";
ffl_dispatch_save_forces( 1, $rows, 'append', array( 3 => 'onsite', 5 => 'alerted' ), array( 5 => 'New' ) );
verify_dispatch( "Nord\nSued\nManual" === $meta['_ffl_einheiten'] && ! isset( $meta['_ffl_ausgerueckt'] ) && '2,3' === $meta['_ffl_vehicle_ids'] && str_contains( $meta['_ffl_alarmiert'], 'New' ), 'Append, manual correction and promotion' );
verify_dispatch( ! str_contains( $meta['_ffl_dispatch_review'], '99-11-3' ), 'Arrival confirmation removes old automatic review note' );
$flat = ffl_dispatch_resources( "Ressourcen\nAlarm\nS3\nS4\nFL ABC 99-11-1, FL ABC 99-11-2\n00:01:00\n00:01:01\n00:01:02", $registry );
verify_dispatch( 2 === count( $flat ) && array( 'review', 'review' ) === array_column( $flat, 'suggestion' ), 'Multiple signs and ambiguous times require review' );

$meta = array( '_ffl_einheiten' => 'Nord', '_ffl_ausgerueckt' => 'FF Nord, Sued', '_ffl_alarmiert' => 'Sued, Ost' );
$legacy = ffl_dispatch_saved_stations( 1 );
verify_dispatch( $legacy['involved'] === array( 'Nord', 'Sued' ) && $legacy['alerted'] === array( 'Ost' ), 'Legacy S3 entries move into involved units once' );
ffl_dispatch_save_forces( 1, $rows, 'append', array(), array() );
verify_dispatch( ! isset( $meta['_ffl_ausgerueckt'] ) && "Nord\nSued" === $meta['_ffl_einheiten'] && '2' === $meta['_ffl_vehicle_ids'], 'Legacy reimport keeps only S4 vehicles' );
