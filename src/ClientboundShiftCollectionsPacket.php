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

namespace pocketmine\network\mcpe\protocol;

use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pocketmine\network\mcpe\protocol\serializer\CommonTypes;
use pocketmine\network\mcpe\protocol\types\ShiftCollection;

class ClientboundShiftCollectionsPacket extends DataPacket implements ClientboundPacket{
	public const NETWORK_ID = ProtocolInfo::CLIENTBOUND_SHIFT_COLLECTIONS_PACKET;

	/**
	 * @var ShiftCollection[]
	 * @phpstan-var list<ShiftCollection>
	 */
	private array $collections;

	/**
	 * @generate-create-func
	 * @param ShiftCollection[] $collections
	 * @phpstan-param list<ShiftCollection> $collections
	 */
	public static function create(array $collections) : self{
		$result = new self;
		$result->collections = $collections;
		return $result;
	}

	/**
	 * @return ShiftCollection[]
	 * @phpstan-return list<ShiftCollection>
	 */
	public function getCollections() : array{ return $this->collections; }

	protected function decodePayload(ByteBufferReader $in) : void{
		$this->collections = CommonTypes::readList($in, ShiftCollection::read(...));
	}

	protected function encodePayload(ByteBufferWriter $out) : void{
		CommonTypes::writeList($out, $this->collections, static fn(ByteBufferWriter $out, ShiftCollection $collection) => $collection->write($out));
	}

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleClientboundShiftCollections($this);
	}
}
