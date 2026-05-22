<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    protected function storagePath(): string
    {
        return storage_path('app/customers.json');
    }

    protected function readAll(): array
    {
        $path = $this->storagePath();
        if (!file_exists($path)) {
            return [];
        }

        $json = file_get_contents($path);
        $data = json_decode($json, true);
        return is_array($data) ? $data : [];
    }

    protected function writeAll(array $data): void
    {
        $path = $this->storagePath();
        @mkdir(dirname($path), 0755, true);
        file_put_contents($path, json_encode(array_values($data), JSON_PRETTY_PRINT));
    }

    public function index()
    {
        $customers = $this->readAll();
        return response()->json([
            'success' => true,
            'message' => 'Daftar customer fetched',
            'data' => $customers,
        ]);
    }

    public function search(Request $request)
    {
        $city = $request->query('city');

        if (!$city) {
            return response()->json([
                'success' => false,
                'message' => 'Query city is required',
                'data' => [],
            ], 422);
        }

        $customers = array_values(array_filter($this->readAll(), function ($customer) use ($city) {
            return strcasecmp((string) ($customer['city'] ?? ''), (string) $city) === 0;
        }));

        return response()->json([
            'success' => true,
            'message' => 'Customers filtered by city',
            'data' => $customers,
        ]);
    }

    public function show($id)
    {
        $customers = $this->readAll();
        foreach ($customers as $c) {
            if ((string) ($c['id'] ?? '') === (string) $id) {
                return response()->json(['success' => true, 'message' => 'Customer found', 'data' => $c]);
            }
        }

        return response()->json(['success' => false, 'message' => 'Customer not found'], 404);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'city' => 'required|string|max:255',
        ]);

        $customers = $this->readAll();
        $ids = array_column($customers, 'id');
        $nextId = $ids ? (max($ids) + 1) : 1;

        $new = [
            'id' => $nextId,
            'name' => $data['name'],
            'city' => $data['city'],
        ];

        $customers[] = $new;
        $this->writeAll($customers);

        return response()->json(['success' => true, 'message' => 'Customer created', 'data' => $new], 201);
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'city' => 'sometimes|required|string|max:255',
        ]);

        $customers = $this->readAll();
        $found = false;
        foreach ($customers as &$c) {
            if ((string) ($c['id'] ?? '') === (string) $id) {
                $found = true;
                if (isset($data['name'])) $c['name'] = $data['name'];
                if (isset($data['city'])) $c['city'] = $data['city'];
                $updated = $c;
                break;
            }
        }

        if (!$found) {
            return response()->json(['success' => false, 'message' => 'Customer not found'], 404);
        }

        $this->writeAll($customers);
        return response()->json(['success' => true, 'message' => 'Customer updated', 'data' => $updated]);
    }

    public function destroy($id)
    {
        $customers = $this->readAll();
        $new = [];
        $found = false;
        foreach ($customers as $c) {
            if ((string) ($c['id'] ?? '') === (string) $id) {
                $found = true;
                continue;
            }
            $new[] = $c;
        }

        if (!$found) {
            return response()->json(['success' => false, 'message' => 'Customer not found'], 404);
        }

        $this->writeAll($new);
        return response()->json(['success' => true, 'message' => 'Customer deleted']);
    }
}
