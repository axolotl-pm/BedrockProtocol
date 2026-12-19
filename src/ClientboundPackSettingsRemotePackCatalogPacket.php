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
use pocketmine\network\mcpe\protocol\types\resourcepacks\RemotePackSettingsPack;

/**
 * Sent to players with permission to use pack settings: the packs that have settings, their setting definitions and
 * current values.
 */
class ClientboundPackSettingsRemotePackCatalogPacket extends DataPacket implements ClientboundPacket{
	public const NETWORK_ID = ProtocolInfo::CLIENTBOUND_PACK_SETTINGS_REMOTE_PACK_CATALOG_PACKET;

	/**
	 * @var RemotePackSettingsPack[]
	 * @phpstan-var list<RemotePackSettingsPack>
	 */
	private array $packs;

	/**
	 * @generate-create-func
	 * @param RemotePackSettingsPack[] $packs
	 * @phpstan-param list<RemotePackSettingsPack> $packs
	 */
	public static function create(array $packs) : self{
		$result = new self;
		$result->packs = $packs;
		return $result;
	}

	/**
	 * @return RemotePackSettingsPack[]
	 * @phpstan-return list<RemotePackSettingsPack>
	 */
	public function getPacks() : array{ return $this->packs; }

	protected function decodePayload(ByteBufferReader $in) : void{
		$this->packs = CommonTypes::readList($in, RemotePackSettingsPack::read(...));
	}

	protected function encodePayload(ByteBufferWriter $out) : void{
		CommonTypes::writeList($out, $this->packs, static fn(ByteBufferWriter $out, RemotePackSettingsPack $pack) => $pack->write($out));
	}

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleClientboundPackSettingsRemotePackCatalog($this);
	}
}
