import {validLocation} from './api.js';
// UI navigation gates. All real availability and permissions remain server enforced.
export const MARKET_KEYS=['nearby','bulk','cross-border'];
export function previewLocationValid(value){return Boolean(value?.confirmed===true&&Number.isFinite(value.lat)&&Math.abs(value.lat)<=90&&Number.isFinite(value.lng)&&Math.abs(value.lng)<=180&&/^[A-Z]{2}$/.test(value.country||''));}
export function locationKey(mode,location){return location?`${mode}:${location.country}:${Number(location.lat).toFixed(5)}:${Number(location.lng).toFixed(5)}:${JSON.stringify(location.zones||[])}`:'';}
export function canEnterMarket(mode,location,selection,market){return Boolean((mode==='preview'?previewLocationValid(location):mode==='live'?validLocation(location):false)&&MARKET_KEYS.includes(market)&&selection?.market===market&&selection?.locationKey===locationKey(mode,location));}
export function availableMarkets(modules){const ids=new Set(modules.map(m=>Number(m.id)));return {nearby:ids.has(1),bulk:ids.has(2),'cross-border':ids.has(2)};}
