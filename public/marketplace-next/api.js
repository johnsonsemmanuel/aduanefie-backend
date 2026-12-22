export class ApiError extends Error {
 constructor(message,status=0,codes=[],payload=null){super(message);this.status=status;this.codes=codes;this.payload=payload;}
}
export function unwrap(data){return data?.content??data?.data??data;}
export function list(data,keys=['products','items']){const value=unwrap(data);if(Array.isArray(value))return value;for(const key of keys)if(Array.isArray(value?.[key]))return value[key];return [];}
export function validLocation(value){return Boolean(value&&Array.isArray(value.zones)&&value.zones.length&&value.zones.every(id=>Number.isInteger(Number(id))&&Number(id)>0)&&Number.isFinite(value.lat)&&Math.abs(value.lat)<=90&&Number.isFinite(value.lng)&&Math.abs(value.lng)<=180&&/^[A-Z]{2}$/.test(value.country||''));}
export function imageUrl(item){const value=item.image_full_url;return safeUrl(typeof value==='string'?value:value?.path);}
export function safeUrl(value){if(!value)return '';try{const url=new URL(value,location.origin);return ['http:','https:'].includes(url.protocol)?url.href:'';}catch{return '';}}
export function unitOf(item){return typeof item.unit==='string'?item.unit:item.unit?.unit||item.unit_type||'';}
export function errorDetails(payload){const errors=payload?.errors;if(Array.isArray(errors))return errors.map(e=>typeof e==='string'?{message:e}:e);if(errors&&typeof errors==='object'){if(errors.message)return [errors];return Object.entries(errors).flatMap(([code,messages])=>(Array.isArray(messages)?messages:[messages]).map(message=>({code,message:String(message)})));}return [];}
export function createApi(settings,context){
 return async function api(path,params={},options={}){
  const {auth=false,json,...fetchOptions}=options;
  const base=settings().apiBase.replace(/\/+$/,'');const url=new URL(`${base}/${path.replace(/^\/+/,'')}`,location.origin);
  for(const [key,value] of Object.entries(params))if(value!==null&&value!==undefined&&value!=='')url.searchParams.set(key,typeof value==='object'?JSON.stringify(value):String(value));
  const ctx=context(),headers={Accept:'application/json','X-localization':'en','X-software-id':'33571750',...fetchOptions.headers};
  if(ctx.module)headers.moduleId=String(ctx.module);
  if(validLocation(ctx.location)){headers.zoneId=JSON.stringify(ctx.location.zones);headers.latitude=String(ctx.location.lat);headers.longitude=String(ctx.location.lng);headers['X-Market-Country']=ctx.location.country;}
  if(auth&&ctx.token)headers.Authorization=`Bearer ${ctx.token}`;
  if(json!==undefined){headers['Content-Type']='application/json';fetchOptions.body=JSON.stringify(json);}
  const controller=new AbortController(),timer=setTimeout(()=>controller.abort(),15000);
  try{
   // Customer API auth is carried by an explicit bearer token. The API's CORS
   // policy does not allow cookies, so keep cross-origin requests credentialless.
   const response=await fetch(url,{credentials:'omit',...fetchOptions,headers,signal:controller.signal});
   let payload;try{payload=await response.json();}catch{throw new ApiError('The server returned an unexpected response. Please try again.',response.status);}
   if(!response.ok){const errors=errorDetails(payload),codes=errors.map(e=>e?.code).filter(Boolean);if(payload?.code)codes.push(payload.code);
    if(codes.includes('zone_mismatch'))window.dispatchEvent(new Event('aduanefie:zone-mismatch'));
    if(auth&&ctx.token&&response.status===401)window.dispatchEvent(new Event('aduanefie:session-expired'));
    const message=codes.includes('preview_access_required')?'The marketplace is temporarily unavailable. Please try again later or contact support.':response.status===401?'Please sign in to continue.':response.status>=500?'The service is temporarily unavailable. Please try again.':codes.some(c=>['zoneId','coordinates','zone_mismatch'].includes(c))?'Choose a delivery location supported by this market.':String(errors[0]?.message||payload?.message||'We could not complete this request.').replaceAll('_',' ');
    throw new ApiError(message,response.status,codes,payload);
   }
   return unwrap(payload);
  }catch(error){if(error instanceof ApiError)throw error;throw new ApiError(error.name==='AbortError'?'The request timed out. Please try again.':'Could not connect. Check your connection and try again.');}finally{clearTimeout(timer);}
 };
}
