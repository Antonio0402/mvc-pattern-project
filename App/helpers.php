<?php
declare( strict_types=1 );
function formatDate( string $date ): string {
	return date( 'd F Y', strtotime( $date ) );
}

function formatDollarAmount( float $amount ): string {
	$isNegative = $amount < 0;

	return $isNegative
		? sprintf( '-$', number_format( abs( $amount ), 2 ) )
		: sprintf( '$', number_format( abs( $amount ) ), 2 );

}