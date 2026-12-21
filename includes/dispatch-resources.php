<?php
/** Resource table parsing and review for dispatch imports. */
if ( ! defined( 'ABSPATH' ) ) exit;

/** Character offsets, including non-ASCII station names. */
function ffl_dispatch_column( $line, $offset ) {
    return preg_match_all( '/./u', substr( $line, 0, $offset ) );
}

/** Read the header again on every page. Never infer S4 from the number of times. */
function ffl_dispatch_table_rows( $text ) {
    $rows = array();
    $columns = array();
    $in_table = false;
    $lines = preg_split( '/\r?\n|\r/', $text );
    $time_pattern = '/\b(?:[01]\d|2[0-3]):[0-5]\d:[0-5]\d\b/';
    $has_table = preg_match( '/^\h*Ressourcen\b/imu', $text );
    foreach ( $lines as $i => $line ) {
        if ( false !== strpos( $line, "\f" ) ) {
            $in_table = false;
            $line = ltrim( $line, "\f" );
        }
        $line = rtrim( $line );
        if ( preg_match( '/^\h*(?:Einsatzrückmeldungen|Rückmeldungen|Einsatzprotokoll|Bemerkungen)\b/iu', $line ) ) break;
        if ( preg_match( '/^\h*Ressourcen\b/iu', $line ) ) {
            $in_table = true;
            $columns = array();
            preg_match_all( '/\b(?:Alarm|S\d)\b/i', $line, $headers, PREG_OFFSET_CAPTURE );
            foreach ( $headers[0] as list( $key, $offset ) ) {
                $columns[ strtoupper( $key ) ] = ffl_dispatch_column( $line, $offset ) + strlen( $key ) / 2;
            }
            if ( ! isset( $columns['ALARM'], $columns['S3'], $columns['S4'] )
                || $columns['S3'] - $columns['ALARM'] < 8 || $columns['S4'] - $columns['S3'] < 8 ) $columns = array();
            continue;
        }
        if ( $has_table && ! $in_table ) continue;
        if ( preg_match( '/^\h*\d+\h*\/\h*\d+\h*$/', $line ) ) {
            $in_table = false;
            continue;
        }
        if ( '' === $line || preg_match( '/^\h*(?:Ausdruck vom|\d{2}:|\d{2}\.\d{2}\.\d{4}|Ressource\b)/iu', $line ) ) continue;
        preg_match_all( $time_pattern, $line, $matches, PREG_OFFSET_CAPTURE );
        $times = $matches[0];
        $name = trim( substr( $line, 0, $times[0][1] ?? strlen( $line ) ) );
        // A flat extractor may put each time on its own line. Keep it for review.
        for ( $j = $i + 1; isset( $lines[ $j ] ) && preg_match( '/^\h*\d{2}:\d{2}:\d{2}\h*$/', $lines[ $j ] ); ++$j ) {
            $times[] = array( trim( $lines[ $j ] ), null );
        }
        if ( ! $times || '' === $name || strlen( $name ) > 160 ) continue;
        if ( preg_match( '/\b[A-Z]{1,6}\d{8,}\b/i', $name ) ) continue;
        if ( ! $in_table && ! preg_match( '/^(?:FL[O]?\s+|\d{2}-\d{1,2}-\d{1,2}\b|FF\s+)/i', $name ) ) continue;
        $status = array();
        foreach ( $times as list( $time, $offset ) ) {
            if ( null === $offset || ! $columns ) continue;
            $center = ffl_dispatch_column( $line, $offset ) + 4;
            $distances = array_map( static function( $x ) use ( $center ) { return abs( $x - $center ); }, $columns );
            $min = min( $distances );
            $keys = array_keys( $distances, $min );
            if ( $min <= 4 && 1 === count( $keys ) ) $status[ $keys[0] ] = $time;
        }
        // Some exports combine several call signs in one cell. The timing cannot
        // be assigned to an individual vehicle in that case.
        $pattern = '/\b(?:FLO?\s+[A-Z]{2,4}\s+)?\d{2}-\d{1,2}-\d{1,2}\b/i';
        if ( preg_match_all( $pattern, $name, $signs ) > 1 && ! trim( preg_replace( $pattern, '', $name ), " ,;/\t" ) ) {
            foreach ( $signs[0] as $sign ) {
                $rows[] = array( 'name' => $sign, 'times' => array_column( $times, 0 ), 'status' => array() );
            }
        } else {
            $rows[] = array( 'name' => $name, 'times' => array_column( $times, 0 ), 'status' => $status );
        }
    }
    return $rows;
}

function ffl_dispatch_station_key( $name ) {
    return strtolower( remove_accents( preg_replace( '/^(?:FFW?|Feuerwehr|Ortsfeuerwehr)\s+/iu', '', trim( $name ) ) ) );
}

/** Limit automatic station suggestions to named brigades and registry entries. */
function ffl_dispatch_resources( $text, $registry ) {
    $resources = array();
    $stations = array();
    foreach ( $registry as $vehicle ) {
        $key = ffl_dispatch_station_key( $vehicle['station'] );
        if ( $key ) $stations[ $key ][ $vehicle['municipality'] ] = $vehicle['station'];
    }
    foreach ( ffl_dispatch_table_rows( $text ) as $row ) {
        $name = $row['name'];
        $key = ffl_normalize_callsign( $name );
        $callsign = '';
        $station = '';
        $vehicle = array();
        $service = preg_match( '/\b(?:KBM|RBM|BAL|GemBM|GBM|Kreisbrandmeister|Gemeindebrandmeister|Landkreis|SGem|[A-Z]-Dienst)\b/iu', $name );
        $other = preg_match( '/^(?:JOH|RK|AKK|SAMA|DRK|RD|POL|THW|DLRG|CHR)\b/i', $name );
        if ( ! $service && ! $other && preg_match( '/^(?:\d{1,3}-\d{1,3}:\s*)?(?:FFW?|Feuerwehr|Ortsfeuerwehr)\s+([\p{L}][\p{L} .\/-]*)$/iu', $name, $m ) ) {
            $station = trim( $m[1] );
            $known = $stations[ ffl_dispatch_station_key( $station ) ] ?? array();
            if ( 1 === count( $known ) ) $station = reset( $known );
            if ( count( $known ) > 1 ) $station = '';
        } elseif ( ! $service && ! $other && ( isset( $registry[ $key ] ) || preg_match( '/^\d{2}-\d{1,2}-\d{1,2}$/', $key ) ) ) {
            $callsign = $key;
            $match = $registry[ $key ] ?? array();
            if ( $match ) {
                $station = trim( $match['station'] );
                if ( count( $stations[ ffl_dispatch_station_key( $station ) ] ?? array() ) > 1 ) {
                    $station .= ' (' . $match['municipality'] . ')';
                }
                if ( $match['active'] ) $vehicle = $match;
            }
        }
        $status = $row['status'];
        $suggestion = 'review';
        if ( isset( $status['ALARM'] ) ) $suggestion = 'alerted';
        if ( isset( $status['S3'] ) ) $suggestion = 'involved';
        if ( isset( $status['S4'] ) ) $suggestion = 'onsite';
        if ( ! $station && ! $vehicle ) $suggestion = 'review';
        $resources[] = array(
            'name' => $name, 'callsign' => $callsign, 'station' => $station, 'vehicle' => $vehicle,
            'status' => $status, 'times' => $row['times'], 'suggestion' => $suggestion,
        );
    }
    return $resources;
}

function ffl_dispatch_status_labels() {
    return array(
        'onsite' => ffl_lang( 'Vor Ort', 'On scene' ),
        'involved' => ffl_lang( 'Beteiligte Wehr / Einheit', 'Unit involved' ),
        'alerted' => ffl_lang( 'Alarmiert', 'Alerted' ),
        'review' => ffl_lang( 'Intern prüfen', 'Review internally' ),
        'skip' => ffl_lang( 'Weglassen', 'Ignore' ),
    );
}

/** Resolve each brigade once. A second vehicle with no S4 cannot undo an arrival. */
function ffl_dispatch_selection( $rows, $choices = array(), $names = array() ) {
    $lists = array( 'involved' => array(), 'alerted' => array(), 'review' => array() );
    $vehicles = array();
    $labels = ffl_dispatch_status_labels();
    foreach ( $rows as $i => $row ) {
        $choice = $choices[ $i ] ?? $row['suggestion'];
        if ( 'departed' === $choice ) $choice = 'involved'; // Pending 10.7.0 preview.
        if ( ! is_string( $choice ) || 'skip' === $choice || ! isset( $labels[ $choice ] ) ) continue;
        $name = $row['station'];
        if ( isset( $names[ $i ] ) && is_string( $names[ $i ] ) ) $name = sanitize_text_field( $names[ $i ] );
        if ( 'onsite' === $choice && $row['vehicle'] ) $vehicles[ $row['callsign'] ] = $row['vehicle'];
        if ( $name && 'review' !== $choice ) $lists[ 'onsite' === $choice ? 'involved' : $choice ][] = $name;
        if ( 'review' === $choice || ( ! $name && ! $row['vehicle'] ) || ( $row['callsign'] && ( ! $row['vehicle'] || 'onsite' !== $choice ) ) ) {
            $info = array_intersect( array( 'S3', 'S4' ), array_keys( $row['status'] ) );
            $lists['review'][] = $row['name'] . ( $name ? ' – ' . $name : '' ) . ' · ' . $labels[ $choice ] . ( $info ? ' (' . implode( '/', $info ) . ')' : '' );
        }
    }
    $lists['vehicles'] = array_map( 'ffl_vehicle_display_label', $vehicles );
    $lists['vehicle_ids'] = array_column( $vehicles, 'id' );
    return $lists;
}

function ffl_dispatch_unique_stations( $lists ) {
    $seen = array();
    foreach ( array( 'involved', 'alerted' ) as $type ) {
        $unique = array();
        foreach ( $lists[ $type ] as $station ) {
            $key = ffl_dispatch_station_key( $station );
            if ( ! $key || isset( $seen[ $key ] ) ) continue;
            $seen[ $key ] = true;
            $unique[] = $station;
        }
        $lists[ $type ] = $unique;
    }
    return $lists;
}

/** Include 10.7.0 responses immediately, even before the next editor save. */
function ffl_dispatch_saved_stations( $post_id ) {
    return ffl_dispatch_unique_stations( array(
        'involved' => array_merge(
            ffl_parse_list( get_post_meta( $post_id, '_ffl_einheiten', true ) ),
            ffl_parse_list( get_post_meta( $post_id, '_ffl_ausgerueckt', true ) )
        ),
        'alerted' => ffl_parse_list( get_post_meta( $post_id, '_ffl_alarmiert', true ) ),
    ) );
}

function ffl_dispatch_existing_force( $post_id, $type, $meta ) {
    if ( in_array( $type, array( 'involved', 'alerted' ), true ) ) {
        return implode( "\n", ffl_dispatch_saved_stations( $post_id )[ $type ] );
    }
    $value = (string) get_post_meta( $post_id, $meta, true );
    if ( 'review' === $type ) {
        $value = str_replace( array( 'Ausgerückt, Ankunft offen', 'Responding, arrival unconfirmed' ), ffl_dispatch_status_labels()['involved'], $value );
    }
    return $value;
}

function ffl_dispatch_force_fields() {
    return array(
        'vehicles' => '_ffl_fahrzeuge', 'involved' => '_ffl_einheiten',
        'alerted' => '_ffl_alarmiert', 'review' => '_ffl_dispatch_review',
    );
}

function ffl_dispatch_save_forces( $target, $rows, $action, $choices, $names ) {
    if ( ! $rows || ! in_array( $action, array( 'append', 'apply' ), true ) ) return;
    $lists = ffl_dispatch_selection( $rows, $choices, $names );
    $fields = ffl_dispatch_force_fields();
    if ( 'append' === $action ) {
        // Remove superseded automatic notes for a corrected row, retaining manual notes.
        $corrected = array_filter( $rows, static function( $row, $i ) use ( $choices ) {
            return isset( $choices[ $i ] ) && in_array( $choices[ $i ], array( 'onsite', 'involved', 'alerted' ), true ) && $choices[ $i ] !== $row['suggestion'];
        }, ARRAY_FILTER_USE_BOTH );
        $superseded = ffl_dispatch_selection( $corrected )['review'];
        foreach ( $fields as $type => $meta ) {
            $old = ffl_dispatch_existing_force( $target, $type, $meta );
            $existing = 'review' === $type ? array_diff( explode( "\n", $old ), $superseded ) : ffl_parse_list( $old );
            $lists[ $type ] = array_merge( $existing, $lists[ $type ] );
        }
        $lists['vehicle_ids'] = array_merge( explode( ',', get_post_meta( $target, '_ffl_vehicle_ids', true ) ), $lists['vehicle_ids'] );
    }
    $lists = ffl_dispatch_unique_stations( $lists );
    foreach ( $fields as $type => $meta ) {
        $value = implode( "\n", array_unique( array_filter( $lists[ $type ] ) ) );
        update_post_meta( $target, $meta, sanitize_textarea_field( $value ) );
    }
    delete_post_meta( $target, '_ffl_ausgerueckt' );
    update_post_meta( $target, '_ffl_vehicle_ids', implode( ',', array_unique( array_filter( array_map( 'absint', $lists['vehicle_ids'] ) ) ) ) );
}

function ffl_dispatch_render_forces( $rows, $target, $form ) {
    if ( ! $rows ) {
        echo '<p>' . esc_html( ffl_lang( 'Keine Ressourcentabelle erkannt. Bitte Kräfte manuell ergänzen.', 'No resource table found. Please enter units manually.' ) ) . '</p>';
        return;
    }
    $existing = array();
    if ( $target ) {
        foreach ( ffl_dispatch_force_fields() as $key => $meta ) {
            $value = ffl_dispatch_existing_force( $target, $key, $meta );
            if ( $value ) $existing[] = $value;
        }
    }
    $labels = ffl_dispatch_status_labels();
    $summary = ffl_dispatch_unique_stations( ffl_dispatch_selection( $rows ) );
    ?>
    <h3><?php echo esc_html( ffl_lang( 'Erkannte Fahrzeuge und alarmierte Einheiten', 'Recognized vehicles and alerted units' ) ); ?></h3>
    <p><?php echo esc_html( ffl_lang( 'Vorschlag aus der PDF. Nur „Vor Ort“ zählt für die Fahrzeugstatistik. Ausgerückte Wehren zählen auch ohne Ankunftszeit als beteiligt. Unbekannte Funkrufnamen bleiben intern. Bei Bedarf Wehr eintragen und Status auswählen.', 'PDF suggestions. Only “On scene” counts towards vehicle statistics. Responding units count as involved even without an arrival time. Unassigned call signs stay internal. Enter a station and select a status as needed.' ) ); ?></p>
    <?php foreach ( array( 'involved', 'alerted' ) as $type ) : if ( ! $summary[ $type ] ) continue; ?>
        <p><strong><?php echo esc_html( 'involved' === $type ? ffl_lang( 'Beteiligte Feuerwehren / Einheiten', 'Units involved' ) : $labels[ $type ] ); ?></strong> · <?php echo esc_html( implode( ', ', $summary[ $type ] ) ); ?></p>
    <?php endforeach; ?>
    <?php if ( $existing ) : ?>
        <details><summary><?php echo esc_html( ffl_lang( 'Vorhandene Angaben anzeigen', 'Show existing entries' ) ); ?></summary>
            <p><?php echo nl2br( esc_html( implode( "\n", $existing ) ) ); ?></p>
        </details>
    <?php endif; ?>
    <p><label><strong><?php echo esc_html( ffl_lang( 'Kräfte und Mittel', 'Units and vehicles' ) ); ?></strong>
        <select<?php echo $form; ?> name="field_action[forces]" style="max-width:100%">
            <option value="append"><?php echo esc_html( ffl_lang( 'Übernehmen und vorhandene Angaben ergänzen', 'Import and keep existing entries' ) ); ?></option>
            <?php if ( $existing ) : ?><option value="apply"><?php echo esc_html( ffl_lang( 'Fahrzeuge, Wehren und Prüfhinweise ersetzen', 'Replace vehicles, units and review notes' ) ); ?></option><?php endif; ?>
            <option value="skip"><?php echo esc_html( ffl_lang( 'Nicht übernehmen', 'Skip' ) ); ?></option>
        </select>
    </label></p>
    <?php if ( $existing ) : ?><p class="description"><?php echo esc_html( ffl_lang( 'Beim Ergänzen bleiben bereits ausgewählte Fahrzeuge im Einsatz. Zum Neuklassifizieren „Ersetzen“ wählen. Dabei entfallen auch manuelle Fahrzeug- und Wehrangaben.', 'Appending keeps existing vehicles selected. To reclassify, choose Replace. This also removes manual vehicle and station entries.' ) ); ?></p><?php endif; ?>
    <div style="max-height:30rem;overflow:auto">
    <?php foreach ( $rows as $i => $row ) :
        $times = array();
        foreach ( array( 'ALARM' => 'Alarm', 'S3' => 'S3', 'S4' => 'S4' ) as $key => $label ) {
            if ( isset( $row['status'][ $key ] ) ) $times[] = $label . ' ' . $row['status'][ $key ];
        }
        ?>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,205px),1fr));gap:10px;padding:10px 4px;border-top:1px solid #ddd;align-items:center">
            <div><strong><?php echo esc_html( trim( $row['name'] . ' ' . ( $row['vehicle']['title'] ?? '' ) ) ); ?></strong>
            <br><small><?php echo esc_html( $times ? implode( ' · ', $times ) : ffl_lang( 'Spalten unklar', 'Unclear columns' ) ); ?></small></div>
            <label><?php echo esc_html( ffl_lang( 'Feuerwehr / Einheit', 'Station / unit' ) ); ?>
                <input<?php echo $form; ?> type="text" style="width:100%" name="dispatch_station[<?php echo (int) $i; ?>]" value="<?php echo esc_attr( $row['station'] ); ?>">
            </label>
            <label><?php echo esc_html( ffl_lang( 'Übernahme', 'Import as' ) ); ?>
                <select<?php echo $form; ?> style="width:100%;max-width:100%" name="dispatch_status[<?php echo (int) $i; ?>]">
                <?php foreach ( $labels as $value => $label ) : ?>
                    <option value="<?php echo esc_attr( $value ); ?>" <?php selected( $value, $row['suggestion'] ); ?>><?php echo esc_html( $label ); ?></option>
                <?php endforeach; ?>
                </select>
            </label>
        </div>
    <?php endforeach; ?>
    </div>
    <input<?php echo $form; ?> type="hidden" name="dispatch_complete" value="1">
    <?php
}
