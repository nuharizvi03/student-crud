// react-frontend/src/__tests__/StudentList.test.jsx

import { render, screen, waitFor } from '@testing-library/react';
import StudentList from '../pages/StudentList';
import { rest } from 'msw';
import { setupServer } from 'msw/node';

const server = setupServer(
  rest.get('http://localhost:8000/api/students', (req, res, ctx) => {
    return res(
      ctx.json([
        { class: 1, name: 'John', email: 'john@example.com' },
        { class: 2, name: 'Jane', email: 'jane@example.com' }
      ])
    );
  })
);

beforeAll(() => server.listen());
afterEach(() => server.resetHandlers());
afterAll(() => server.close());

test('displays students fetched from API', async () => {
  render(<StudentList />);
  await waitFor(() => screen.getByText('John'));
  expect(screen.getByText('Jane')).toBeInTheDocument();
});
