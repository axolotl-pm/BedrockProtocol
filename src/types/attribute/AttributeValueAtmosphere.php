<?php

/*
 * This file is part of BedrockProtocol.
 * Copyright (C) 2014-2022 PocketMine Team <https://github.com/pmmp/BedrockProtocol>
 *
 * BedrockProtocol is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Lesser General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 */

declare(strict_types=1);

namespace pocketmine\network\mcpe\protocol\types\attribute;

use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;
use pocketmine\network\mcpe\protocol\serializer\CommonTypes;

/**
 * Spec name: AtmosphereAttributeData
 * @see AttributeEnvironment
 */
final class AttributeValueAtmosphere extends AttributeValue{
	public const ID = AttributeValueType::ATMOSPHERE;

	public const OPERATION_OVERRIDE = "override";
	public const OPERATION_ALPHA_BLEND = "alpha_blend";

	public function __construct(
		private ?AttributeValueColorValue $skyZenithColor,
		private ?AttributeValueColorValue $skyHorizonColor,
		private ?float $horizonBlendMin,
		private ?float $horizonBlendStart,
		private ?float $horizonBlendMieStart,
		private ?float $horizonBlendMax,
		private ?float $rayleighStrength,
		private ?float $sunMieStrength,
		private ?float $moonMieStrength,
		private ?float $sunGlareShape,
		private string $operation,
	){}

	public function getTypeId() : int{
		return self::ID;
	}

	public function getSkyZenithColor() : ?AttributeValueColorValue{ return $this->skyZenithColor; }

	public function getSkyHorizonColor() : ?AttributeValueColorValue{ return $this->skyHorizonColor; }

	public function getHorizonBlendMin() : ?float{ return $this->horizonBlendMin; }

	public function getHorizonBlendStart() : ?float{ return $this->horizonBlendStart; }

	public function getHorizonBlendMieStart() : ?float{ return $this->horizonBlendMieStart; }

	public function getHorizonBlendMax() : ?float{ return $this->horizonBlendMax; }

	public function getRayleighStrength() : ?float{ return $this->rayleighStrength; }

	public function getSunMieStrength() : ?float{ return $this->sunMieStrength; }

	public function getMoonMieStrength() : ?float{ return $this->moonMieStrength; }

	public function getSunGlareShape() : ?float{ return $this->sunGlareShape; }

	public function getOperation() : string{ return $this->operation; }

	public static function read(ByteBufferReader $in) : self{
		$skyZenithColor = CommonTypes::readOptional($in, AttributeValueColorRGBArray::readRGB(...));
		$skyHorizonColor = CommonTypes::readOptional($in, AttributeValueColorRGBArray::readRGB(...));
		$horizonBlendMin = CommonTypes::readOptional($in, LE::readFloat(...));
		$horizonBlendStart = CommonTypes::readOptional($in, LE::readFloat(...));
		$horizonBlendMieStart = CommonTypes::readOptional($in, LE::readFloat(...));
		$horizonBlendMax = CommonTypes::readOptional($in, LE::readFloat(...));
		$rayleighStrength = CommonTypes::readOptional($in, LE::readFloat(...));
		$sunMieStrength = CommonTypes::readOptional($in, LE::readFloat(...));
		$moonMieStrength = CommonTypes::readOptional($in, LE::readFloat(...));
		$sunGlareShape = CommonTypes::readOptional($in, LE::readFloat(...));
		$operation = CommonTypes::getString($in);

		return new self(
			$skyZenithColor,
			$skyHorizonColor,
			$horizonBlendMin,
			$horizonBlendStart,
			$horizonBlendMieStart,
			$horizonBlendMax,
			$rayleighStrength,
			$sunMieStrength,
			$moonMieStrength,
			$sunGlareShape,
			$operation
		);
	}

	public function write(ByteBufferWriter $out) : void{
		CommonTypes::writeOptional($out, $this->skyZenithColor, AttributeValueColorRGBArray::writeRGB(...));
		CommonTypes::writeOptional($out, $this->skyHorizonColor, AttributeValueColorRGBArray::writeRGB(...));
		CommonTypes::writeOptional($out, $this->horizonBlendMin, LE::writeFloat(...));
		CommonTypes::writeOptional($out, $this->horizonBlendStart, LE::writeFloat(...));
		CommonTypes::writeOptional($out, $this->horizonBlendMieStart, LE::writeFloat(...));
		CommonTypes::writeOptional($out, $this->horizonBlendMax, LE::writeFloat(...));
		CommonTypes::writeOptional($out, $this->rayleighStrength, LE::writeFloat(...));
		CommonTypes::writeOptional($out, $this->sunMieStrength, LE::writeFloat(...));
		CommonTypes::writeOptional($out, $this->moonMieStrength, LE::writeFloat(...));
		CommonTypes::writeOptional($out, $this->sunGlareShape, LE::writeFloat(...));
		CommonTypes::putString($out, $this->operation);
	}
}
