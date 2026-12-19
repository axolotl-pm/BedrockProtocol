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

namespace pocketmine\network\mcpe\protocol\types\resourcepacks;

use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;
use pocketmine\network\mcpe\protocol\PacketDecodeException;
use pocketmine\network\mcpe\protocol\serializer\CommonTypes;
use function count;

/**
 * Spec name: RemotePackSettingsLocalization
 */
final class RemotePackSettingsLocalization{

	/**
	 * @param string[] $localizedValues
	 * @phpstan-param array<string, string> $localizedValues
	 */
	public function __construct(
		private string $locKey,
		private array $localizedValues
	){}

	public function getLocKey() : string{ return $this->locKey; }

	/**
	 * @return string[]
	 * @phpstan-return array<string, string>
	 */
	public function getLocalizedValues() : array{ return $this->localizedValues; }

	public static function read(ByteBufferReader $in) : self{
		$locKey = CommonTypes::getString($in);
		$localizedValues = [];
		$entries = CommonTypes::readList($in, static fn(ByteBufferReader $in) : array => [CommonTypes::getString($in), CommonTypes::getString($in)]);
		foreach($entries as [$language, $value]){
			if(isset($localizedValues[$language])){
				throw new PacketDecodeException("Repeated localized value for \"$language\"");
			}
			$localizedValues[$language] = $value;
		}

		return new self($locKey, $localizedValues);
	}

	public function write(ByteBufferWriter $out) : void{
		CommonTypes::putString($out, $this->locKey);
		VarInt::writeUnsignedInt($out, count($this->localizedValues));
		foreach($this->localizedValues as $language => $value){
			CommonTypes::putString($out, (string) $language);
			CommonTypes::putString($out, $value);
		}
	}
}
