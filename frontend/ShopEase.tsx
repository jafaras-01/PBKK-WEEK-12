import React, { useEffect, useState } from 'react';

export interface AddressItem {
  id: number;
  recipient_name: string;
  phone: string;
  full_address: string;
  city: string;
  province: string;
  postal_code: string;
}

export const ShopEaseCustomerAddresses: React.FC = () => {
  const [csrfToken, setCsrfToken] = useState('');
  const [addresses, setAddresses] = useState<AddressItem[]>([]);

  useEffect(() => {
    fetch('/api/session', { credentials: 'include' })
      .then((r) => r.json())
      .then((d) => setCsrfToken(d.csrf_token || ''));

    fetch('/api/addresses', { credentials: 'include' })
      .then((r) => r.json())
      .then((d) => setAddresses(d.addresses || []));
  }, []);

  const deleteAddress = async (id: number) => {
    const res = await fetch(`/api/addresses/${id}/delete`, {
      method: 'POST',
      credentials: 'include',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': csrfToken },
    });
    const data = await res.json();
    if (data.ok) setAddresses(data.addresses);
  };

  return (
    <section>
      <h2>Alamat Pengiriman Saya</h2>
      <ul>
        {addresses.map((addr) => (
          <li key={addr.id}>
            <strong>{addr.recipient_name}</strong> — {addr.full_address}, {addr.city} ({addr.postal_code})
            <button type="button" onClick={() => deleteAddress(addr.id)}>Hapus</button>
          </li>
        ))}
      </ul>
    </section>
  );
};

export default ShopEaseCustomerAddresses;
